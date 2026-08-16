<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Services\DocumentTypeService;

class StudentController extends Controller
{

    public function __construct(
        protected DocumentTypeService $documentTypeService
    ){}
   public function nopDon()
   {
    return view('student.submit-application',['documentTypes' => $this->documentTypeService->getAll(),]);
   }
}