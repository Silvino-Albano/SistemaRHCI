<?php

namespace App\Http\Controllers;

class RecruitmentController extends Controller
{
    /**
     * NOTA: schema real ita-nian LAIHA tabela ba rekrutamentu/aplikasaun
     * emprego. Pájina ida-ne'e mesak placeholder — se ita hakarak
     * funcionalidade ida-ne'e loloos, hau bele sujere tabela foun
     * (ex: "job_postings", "job_applications") no rebuild kontrolador
     * ida-ne'e. Favor avisa se presiza.
     */
    public function index()
    {
        return view('recruitment.index');
    }
}
