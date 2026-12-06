<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Debtor extends Model
{
    public function loans() {
        return $this->hasMany(Loan::class);
    }

    public function getFullNameAttribute() {
        return $this->lname.', '.$this->fname;
    }

    public function getAddressAttribute() {
        return $this->barangay.', '.$this->town.', '.$this->province;
    }
}
