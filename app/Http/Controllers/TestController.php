<?php

namespace App\Http\Controllers;

use App\Services\Daisy\DaisyApi;

class TestController extends Controller
{
   public function test()
   {
       $daisy = new DaisyApi();
       //Get DaisyID
       $daisyID = $daisy->getDaisyPersonId('rydi5898');

       dd($daisy->getDaisyUsername($daisyID));


       dd('Test');
       /*return (new \Statamic\View\View)
           ->template('home.partials.search.staff')
           ->layout('mylayout');*/
   }

    public function server()
    {
        dd($_SERVER);
    }
}
