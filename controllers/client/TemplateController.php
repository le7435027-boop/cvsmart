<?php

class TemplateController extends Controller
{
    // Thư viện mẫu CV công khai
    public function index()
    {
        $filters = [
            'tier'        => $this->input('tier'),
            'layout'      => $this->input('layout'),
            'industry_id' => $this->input('industry_id'),
            'q'           => $this->input('q'),
        ];

        $userTier = auth() ? (new Subscription())->tierFor($this->userId()) : 'free';
        $templates = (new CvTemplate())->published($filters);
        foreach ($templates as &$t) {
            $t['locked'] = !CvTemplate::tierAllows($userTier, $t['access_tier']);
        }

        $this->render('client/templates/index', [
            'filters'    => $filters,
            'templates'  => $templates,
            'industries' => (new Industry())->all('name ASC'),
            'userTier'   => $userTier,
        ], 'Mẫu CV');
    }
}
