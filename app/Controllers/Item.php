<?php

namespace App\Controllers;

use App\Models\ItemModel;

class item extends BaseController
{
    protected $item;

    public function __construct()
    {
        $this->item = new ItemModel();
    }

    public function create()
    {
        return view('item/create');
    }

    public function store()
    {
        // Validasi form
        $validation = \Config\Services::validation();
        $validation->setRules([
            'nama_item'     => 'required',
            'jenis_item' => 'required',
            'detail_item'     => 'required',
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->with('error', implode('<br>', $validation->getErrors()));
        }

        // ============== Upload Foto ==============
        $foto = $this->request->getFile('foto');
        $namafoto = null;

        if ($foto && $foto->isValid() && !$foto->hasMoved()) {
            $namafoto = $foto->getRandomName();
            $foto->move(FCPATH . 'uploads/item', $namafoto);
        }

        // ============== Simpan Data ==============
        $this->item->save([
            'nama_item'     => $this->request->getPost('nama_item'),
            'jenis_item' => $this->request->getPost('jenis_item'),
            'detail_item'     => $this->request->getPost('detail_item'),
            'foto'     => $namafoto
        ]);

        return redirect()->to('/item')->with('success', 'Item berhasil ditambahkan!');
    }

    // Tambahannya ini
    public function index()
    {
        $data['item'] = $this->item->findAll();
        return view('item/index', $data);
    }

    public function edit($id)
    {
        $data['item'] = $this->item->find($id);
        return view('item/edit', $data);
    }

    public function update($id)
    {
        $item = $this->item->find($id);  // Ambil data item lama

        $fotoBaru = $this->request->getFile('foto');

        // Default: gunakan foto lama
        $namafoto = $item['foto'];

        // Jika item upload foto baru
        if ($fotoBaru && $fotoBaru->isValid() && $fotoBaru->getName() != '') {

            // Hapus foto lama jika ada
            if (!empty($item['foto']) && file_exists(FCPATH . 'uploads/item/' . $item['foto'])) {
                unlink(FCPATH . 'uploads/item/' . $item['foto']);
            }

            // Simpan foto baru
            $namafoto = $fotoBaru->getRandomName();
            $fotoBaru->move(FCPATH . 'uploads/item', $namafoto);
        }

        // Data yang akan diupdate
        $data = [
            'nama_item'     => $this->request->getPost('nama_item'),
            'jenis_item' => $this->request->getPost('jenis_item'),
            'detail_item'     => $this->request->getPost('detail_item'),
            'foto'     => $namafoto
        ];

        $this->item->update($id, $data);

        return redirect()->to('/item')->with('success', 'Data item berhasil diupdate!');
    }


    public function delete($id)
    {
        $item = $this->item->find($id);

        // hapus foto jika ada
        if ($item['foto'] && file_exists(FCPATH . 'uploads/item/' . $item['foto'])) {
            unlink(FCPATH . 'uploads/item/' . $item['foto']);
        }

        $this->item->delete($id);

        return redirect()->to('/item')->with('success', 'item berhasil dihapus!');
    }
    // sampai sini
}
