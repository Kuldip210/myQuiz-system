<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MCQ_Record extends Model
{
    //
    protected $table="mcq_records";
    function scopeWithMCQ($query){
       return $query->join('mcqs','mcq_records.mcq_id','=','mcqs.id')
       ->select('mcqs.question','mcq_records.*');
    }

    public function mcq()
{
    return $this->belongsTo(\App\Models\Mcq::class, 'mcq_id', 'id');
}

public function record()
{
    return $this->belongsTo(\App\Models\Record::class, 'record_id');
}


}
