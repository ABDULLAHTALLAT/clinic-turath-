<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PatientFile extends Model
{
    use \App\Models\Concerns\BelongsToClinic;
    use \App\Models\Concerns\Auditable;

    public const KINDS = ['lab' => 'تحاليل', 'xray' => 'أشعة', 'other' => 'أخرى'];

    public const RULES = [
        'kind' => 'required|in:lab,xray,other',
        'files' => 'required|array|min:1|max:5',
        'files.*' => 'file|mimes:pdf,jpg,jpeg,png,webp|max:15360',
    ];

    protected $guarded = [];

    public function lab() { return $this->belongsTo(Lab::class); }

    public function patient() { return $this->belongsTo(Patient::class)->withTrashed(); }

    /** يحفظ الملفات على قرص خاص غير متاح للعامة. */
    public static function storeFor(Patient $patient, array $files, string $kind, ?int $userId = null, ?int $labId = null): void
    {
        foreach ($files as $file) {
            $path = $file->storeAs("patient_files/{$patient->clinic_id}/{$patient->id}", Str::random(40).'.'.$file->extension(), 'local');
            static::create([
                'patient_id' => $patient->id,
                'kind' => $kind,
                'original_name' => Str::limit($file->getClientOriginalName(), 150, ''),
                'path' => $path,
                'size' => $file->getSize(),
                'uploaded_by' => $userId,
                'lab_id' => $labId,
            ]);
        }
    }

    protected static function booted(): void
    {
        static::deleted(fn ($f) => Storage::disk('local')->delete($f->path));
    }
}
