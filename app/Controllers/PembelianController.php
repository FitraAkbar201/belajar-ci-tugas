<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\TransactionModel;
use App\Models\TransactionDetailModel;

class PembelianController extends BaseController
{
    protected $transactionModel;
    protected $transactionDetailModel;

    public function __construct()
    {
        helper(['number']);
        $this->transactionModel = new TransactionModel();
        $this->transactionDetailModel = new TransactionDetailModel();
    }

    public function index()
    {
        $transactions = $this->transactionModel->orderBy('created_at', 'DESC')->findAll();
        $transactionIds = array_column($transactions, 'id');

        $products = $this->transactionDetailModel->getProductsByTransactionIds($transactionIds);

        $data = [
            'transactions' => $transactions,
            'products' => $products
        ];

        return view('pembelian/index', $data);
    }

    public function updateStatus($id)
    {
        $transaction = $this->transactionModel->find($id);

        if (!$transaction) {
            session()->setFlashdata('failed', 'Data pembelian tidak ditemukan');
            return redirect()->to(base_url('pembelian'));
        }

        $rules = [
            'status' => 'required|in_list[0,1]',
        ];

        if (!$this->validate($rules)) {
            session()->setFlashdata('failed', $this->validator->listErrors());
            return redirect()->to(base_url('pembelian'));
        }

        $this->transactionModel->update($id, [
            'status' => $this->request->getPost('status'),
        ]);

        return redirect()->to(base_url('pembelian'))->with('success', 'Status pembelian berhasil diubah');
    }
}
