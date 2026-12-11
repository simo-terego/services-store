<?php

namespace Simo\Services\Http\Controllers\Shop;

use Simo\Services\Http\Requests\InquiryRequest;
use Simo\Services\Repositories\InquiryRepository;
use Simo\Services\Support\AdminNotifier;
use Webkul\Shop\Http\Controllers\Controller;

class InquiryController extends Controller
{
    public function __construct(
        protected InquiryRepository $inquiryRepository
    ) {}

    public function store(InquiryRequest $request)
    {
        $inquiry = $this->inquiryRepository->create([
            'name' => $request->input('name'),
            'phone' => $request->input('phone'),
            'question' => $request->input('question'),
            'status' => 'new',
        ]);

        AdminNotifier::notifyInquiry($inquiry);

        return redirect()
            ->back()
            ->with('inquiry_success', trans('simo-services::app.shop.inquiries.created'));
    }
}
