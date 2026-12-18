<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Customer extends Model {
 protected $guarded=['id'];
 public function documents() { return $this->hasMany(CustomerDocument::class)->latest(); }
 public function portalUsers() { return $this->hasMany(User::class); }
}
