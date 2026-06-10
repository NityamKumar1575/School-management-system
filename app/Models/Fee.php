<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fee extends Model
{
    protected $table = 'fees'; // maps to your table
    protected $fillable = ['student_id','amount','status','due_date'];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}



