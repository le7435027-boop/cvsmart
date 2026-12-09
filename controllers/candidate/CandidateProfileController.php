<?php

class CandidateProfileController extends Controller
{
    public function edit()
    {
        $profile = new CandidateProfile();
        $this->render('candidate/profile/edit', [
            'profile'     => $profile->full($this->userId()),
            'allSkills'   => (new Skill())->grouped(),
            'mySkillIds'  => array_map('intval', array_column($profile->skills($this->userId()), 'id')),
        ], 'Hồ sơ cá nhân');
    }

    // POST
    public function update()
    {
        $uid  = $this->userId();
        $data = [
            'full_name' => (string) $this->input('full_name', ''),
            'phone'     => (string) $this->input('phone', ''),
        ];
        $p = [
            'headline'            => $this->input('headline') ?: null,
            'current_company'     => $this->input('current_company') ?: null,
            'location'            => $this->input('location') ?: null,
            'years_experience'    => $this->input('years_experience') !== '' ? $this->input('years_experience') : null,
            'expected_salary_min' => $this->input('expected_salary_min') !== '' ? $this->input('expected_salary_min') : null,
            'expected_salary_max' => $this->input('expected_salary_max') !== '' ? $this->input('expected_salary_max') : null,
            'work_mode_pref'      => $this->input('work_mode_pref') ?: null,
            'availability'        => $this->input('availability') ?: null,
            'education'           => $this->input('education') ?: null,
            'english_level'       => $this->input('english_level') ?: null,
            'linkedin_url'        => $this->input('linkedin_url') ?: null,
            'github_url'          => $this->input('github_url') ?: null,
            'portfolio_url'       => $this->input('portfolio_url') ?: null,
        ];

        $errors = $this->validate($data + $p, [
            'full_name' => 'required|max:255', 'phone' => 'max:20',
            'headline' => 'max:255', 'current_company' => 'max:255', 'location' => 'max:255',
            'years_experience' => 'numeric', 'expected_salary_min' => 'int', 'expected_salary_max' => 'int',
            'availability' => 'in:open_now,considering,recently_applied,contacted',
            'education' => 'max:255', 'english_level' => 'max:50',
            'linkedin_url' => 'max:255', 'github_url' => 'max:255', 'portfolio_url' => 'max:255',
        ], ['full_name' => 'Họ tên', 'phone' => 'Số điện thoại', 'years_experience' => 'Số năm kinh nghiệm']);

        if (!$errors && $p['expected_salary_min'] !== null && $p['expected_salary_max'] !== null
            && (int) $p['expected_salary_min'] > (int) $p['expected_salary_max']) {
            $errors['expected_salary_max'] = 'Mức lương tối đa phải lớn hơn mức tối thiểu.';
        }

        // Ảnh đại diện (không bắt buộc)
        $avatar = null;
        if (!$errors) {
            try {
                $avatar = upload_image('avatars', $_FILES['avatar'] ?? null);
            } catch (Exception $e) {
                $errors['avatar'] = $e->getMessage();
            }
        }
        if ($errors) {
            $this->failValidation($errors, 'candidate/profile');
        }

        $userUpdate = ['full_name' => $data['full_name'], 'phone' => $data['phone'] ?: null];
        if ($avatar) {
            $userUpdate['avatar_url'] = $avatar;
        }

        $profile = new CandidateProfile();
        $profile->transaction(function () use ($uid, $userUpdate, $p, $profile) {
            (new User())->update($uid, $userUpdate);
            $profile->save($uid, $p);
            $profile->syncSkills($uid, (array) ($_POST['skills'] ?? []));
            $profile->syncCertifications($uid, $this->certificationsFromPost());
        });

        $_SESSION['user']['full_name'] = $userUpdate['full_name'];
        if ($avatar) $_SESSION['user']['avatar_url'] = $avatar;

        flash('success', 'Đã cập nhật hồ sơ.');
        $this->redirect('candidate/profile');
    }

    private function certificationsFromPost(): array
    {
        $out = [];
        foreach ((array) ($_POST['certifications'] ?? []) as $c) {
            if (is_array($c)) $out[] = ['name' => $c['name'] ?? '', 'issuer' => $c['issuer'] ?? ''];
        }
        return $out;
    }
}
