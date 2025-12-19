<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Record extends Model
{
    //
    function scopeWithQuiz($query){
        return $query->join('quizzes','records.quiz_id',"=","quizzes.id")
        ->select('quizzes.*','records.*');
    }

    public function quiz()
{
    return $this->belongsTo(\App\Models\Quiz::class, 'quiz_id', 'id');
}

 public function mcqRecords()
    {
        return $this->hasMany(\App\Models\MCQ_Record::class, 'record_id', 'id');
    }

    public function quizzes(){
         return  $this->belongsTo(Quiz::class);
    }
}
