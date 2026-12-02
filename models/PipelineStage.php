<?php

class PipelineStage extends BaseModel
{
    protected $table = 'pipeline_stages';

    public function ordered(): array
    {
        return $this->all('sort_order ASC');
    }

    public function idByCode(string $code): ?int
    {
        $id = $this->fetchValue("SELECT id FROM pipeline_stages WHERE code = ?", [$code]);
        return $id ? (int) $id : null;
    }
}
