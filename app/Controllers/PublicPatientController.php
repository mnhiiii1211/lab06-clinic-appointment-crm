<?php
class PublicPatientController
{
    public function __construct(private PublicPatientService $service) {}

    public function create(): void
    {
        render('public-patients/create', ['title' => 'Public Patient Registration', 'errors' => [], 'old' => []]);
    }

    public function store(): void
    {
        $result = $this->service->storePublicLead($_POST);
        if (!$result['success']) {
            render('public-patients/create', [
                'title' => 'Public Patient Registration',
                'errors' => $result['errors'],
                'old' => $result['values'] ?? $_POST,
            ]);
            return;
        }
        flash('success', 'Gửi thông tin tư vấn thành công. PRG đã redirect về form công khai.');
        redirect('/public-patients/create');
    }
}
