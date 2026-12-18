<?php

namespace App\Http\Controllers;

use App\Models\CustomerDocument;
use App\Support\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{DB, Gate, Storage};

class PortalController extends Controller
{
    public const CATEGORIES = [
        'Guia DAS / DARF' => 'Guias de Impostos (DAS / DARF)',
        'Folha / DP' => 'Folha de Pagamento / FGTS / eSocial',
        'Certidões / CND' => 'Certidões Negativas (CND)',
        'Balancetes / Relatórios' => 'Balancetes e Demonstrativos',
        'Societário / Contratos' => 'Documentos Societários',
    ];

    public function index(Request $r)
    {
        Gate::authorize('client');
        $customer = auth()->user()->customer;
        abort_unless($customer, 403);

        $category = $r->query('category');
        $documents = $customer->documents()
            ->when($category, fn($q) => $q->where('category', $category))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        $requests = DB::table('service_requests')
            ->where('customer_id', $customer->id)
            ->latest('created_at')
            ->limit(10)
            ->get();

        return view('portal.dashboard', [
            'customer' => $customer,
            'documents' => $documents,
            'requests' => $requests,
            'categories' => self::CATEGORIES,
            'activeCategory' => $category,
        ]);
    }

    public function download(CustomerDocument $document)
    {
        Gate::authorize('client');
        abort_unless($document->customer_id === auth()->user()->customer_id, 403);
        abort_unless(Storage::disk('local')->exists($document->path), 404);

        Company::audit('downloaded', 'customer_document', $document->id);

        return Storage::disk('local')->download($document->path, $document->name, [
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
