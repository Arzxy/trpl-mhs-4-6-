<?php

namespace App\Http\Controllers;

use GuzzleHttp\Client;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    const API_URL = "http://localhost:8000/api/student";

    public function index(Request $request)
    {
        $current_url = url()->current();
        $client = new Client();
        $url = static::API_URL;

        if ($request->input('page') != '') {
            $url .= '?page' . $request->input('page');
        }

        $response = $client->request('GET', $url);
        $result = $response->getBody()->getContents();
        $data = json_decode($result, true);

        $datas = $data['data'];
        foreach ($datas['links'] as $key => $value) {
            $datas['links'][$key]['url2'] = str_replace(static::API_URL, $current_url, $value['url']);
        }

        return view('student.index', ['data' => $datas]);
    }

    public function store(Request $request)
    {
        $parameter = [
            'nim' => $request->nim,
            'nama' => $request->nama,
            'prodi' => $request->prodi,
            'tanggal_lahir' => $request->tanggal_lahir,
            'email' => $request->email,
            'alamat' => $request->alamat
        ];

        $client = new Client();
        $url = "http://localhost:8000/api/student";

        $response = $client->request('POST', $url, [
            'headers' => ['Content-type' => 'application/json'],
            'body' => json_encode($parameter)
        ]);
        $content = $response->getBody()->getContents();
        $contentArray = json_decode($content, true);

        if ($contentArray['status']) {
            return redirect()->to('student')->with('success', $contentArray['message']);
        } else {
            $error = $contentArray['data'];
            return redirect()->to('student')->withErrors($error)->withInput();
        }
    }

    public function edit(string $id)
    {
        $client = new Client();
        $url = "http://localhost:8000/api/student/$id";

        $response = $client->request('GET', $url);
        $result = $response->getBody()->getContents();
        $data = json_decode($result, true);

        if ($data['status']) {
            return view('student.index', ['data' => $data['data']]);
        } else {
            return redirect()->to('student')->withErrors($data['message']);
        }
    }

    public function update(Request $request, string $id)
    {
        $parameter = [
            'nim' => $request->nim,
            'nama' => $request->nama,
            'prodi' => $request->prodi,
            'tanggal_lahir' => $request->tanggal_lahir,
            'email' => $request->email,
            'alamat' => $request->alamat
        ];

        $client = new Client();
        $url = "http://localhost:8000/api/student/update/$id";

        $response = $client->request('PUT', $url, [
            //header yangn dikirim ke api
            'headers' => ['Content-type' => 'application/json'],

            // ngubah paramete ke dalam bentuk json
            'body' => json_encode($parameter)
        ]);

        // dapetin isi json
        $content = $response->getBody()->getContents();

        // ubah ke dalam array
        $contentArray = json_decode($content, true);

        if ($contentArray['status']) {
            return redirect()->to('student')->with('success', $contentArray['message']);
        } else {
            $error = $contentArray['data'];
            return redirect()->to('student')->withErrors($error)->withInput();
        }
    }

    public function destroy(string $id)
    {
        $client = new Client();
        $url = "http://localhost:8000/api/student/delete/$id";

        $response = $client->request('DELETE', $url);
        $result = $response->getBody()->getContents();
        $data = json_decode($result, true);

        if ($data['status']) {
            return redirect()->to('student')->with('success', $data['message']);
        } else {
            return redirect()->to('student')->withErrors($data['message']);
        }
    }
}
