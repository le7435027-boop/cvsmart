<?php

class TemplateController extends Controller
{
    // Thư viện mẫu CV công khai, cho phép khách xem và lọc mẫu.
    public function index()
    {
        $filters = [
            'tier'        => $this->input('tier'),
            'layout'      => $this->input('layout'),
            'industry_id' => $this->input('industry_id'),
            'q'           => $this->input('q'),
            'sort'        => $this->input('sort', 'popular'),
        ];

        $userTier = auth() ? (new Subscription())->tierFor($this->userId()) : 'free';
        $templates = (new CvTemplate())->published($filters);

        // Sắp xếp sau khi truy vấn để không phải thay đổi schema/model hiện tại.
        if ($filters['sort'] === 'ats') {
            usort($templates, static fn($a, $b) => (float)($b['ats_score'] ?? 0) <=> (float)($a['ats_score'] ?? 0));
        } elseif ($filters['sort'] === 'name') {
            usort($templates, static fn($a, $b) => strcasecmp((string)($a['name'] ?? ''), (string)($b['name'] ?? '')));
        }

        foreach ($templates as &$template) {
            $template['locked'] = !CvTemplate::tierAllows($userTier, (string)($template['access_tier'] ?? 'free'));
        }
        unset($template);

        $this->render('client/templates/index', [
            'filters'    => $filters,
            'templates'  => $templates,
            'industries' => (new Industry())->all('name ASC'),
            'userTier'   => $userTier,
        ], 'Thư viện mẫu CV');
    }


    // Xem trước chi tiết một mẫu CV: công khai cho cả Guest.
    public function preview()
    {
        $id = $this->intInput('id');
        $template = $id > 0 ? (new CvTemplate())->find($id) : null;
        if (!$template || ($template['status'] ?? '') !== 'published') {
            $this->notFound('Mẫu CV không tồn tại hoặc chưa được xuất bản.');
            return;
        }

        $userTier = auth() ? (new Subscription())->tierFor($this->userId()) : 'free';
        $template['locked'] = !CvTemplate::tierAllows($userTier, (string)($template['access_tier'] ?? 'free'));
        // Chỉ lấy ngành nghề thực sự được liên kết với mẫu, không hiển thị toàn bộ ngành.
        $template['industries'] = (new CvTemplate())->industryNames((int) $template['id']);

        $this->render('client/templates/preview', [
            'template' => $template,
            'userTier' => $userTier,
        ], 'Xem trước ' . ($template['name'] ?? 'mẫu CV'));
    }

}
