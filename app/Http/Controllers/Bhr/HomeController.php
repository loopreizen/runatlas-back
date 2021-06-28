<?php

namespace App\Http\Controllers\Bhr;

use XMLWriter;
use App\Models\Booking\Core;
use Illuminate\Http\Request;
use App\Classes\FadiroRecapWriter;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use App\Repositories\Bhr\WebProfileRepository;

class HomeController extends Controller
{

    public function __construct(WebProfileRepository $webprofiles){
        $this->webprofiles = $webprofiles;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // $des = \App\Destination::first();
        // print $des->getKeyName();
        $webprofiles = $this->webprofiles->fullDomains();
        return view('bhr.home.index', compact('webprofiles'));
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function show()
    {
    	$json = Storage::disk('lang')->get('nl.json');
        return view('bhr.home.test', compact('json'));
    }

    public function edit(Request $request)
    {
    	// dd(json_decode($request->data));
    	Storage::disk('lang')->put('nl.json', $request->data);

    	return redirect()->route('bhr-test')->with('success', "Aangepast!");
    }

    public function dump()
    {
        $dump = \App\ArrangementDistance::where('concept', false)->where('offline', false)->orderBy('name')->get();
        return view('bhr.home.dump', compact('dump'));
    }

    public function testWriter()
    {

        $booking = Core::find('ac195b6a-d7e1-11eb-8d40-00155d01940c');

        $frw = new FadiroRecapWriter($booking);
        $frw->openMemory();
        $frw->setIndent(true);
        $frw->setIndentString('     ');

        $frw->startDocument('1.0', 'UTF-8');

        $frw->createElement('DynamicPackageMessage', ["VersionID" => "1.0"]);
        $frw->createControlHeader();

        $frw->createElement('DPResponse');
        $frw->createElement('RecapResponse');
        $frw->createElement('ProvidersInThisBooking');

        $frw->createElement('Provider', ["Type" => "Flight"]);
        
        $frw->createElement('Name', null, "Transavia");
        $frw->endElement();

        $frw->createElement("Supplier", ["ID" => "HV"], "Transavia Airlines C.V.");
        $frw->endElement();

        $frw->endElement();

        $frw->endDocument();
        return response($frw->outputMemory())->withHeaders([
            'Content-Type' => 'text/xml',
        ]);
    }


}
