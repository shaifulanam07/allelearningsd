<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Ujian;
use App\Models\SoalUjian;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;

class SoalImportTest extends TestCase
{
    /**
     * Test kuis excel import preview and save operations.
     */
    public function test_excel_import_preview_and_save()
    {
        // 1. Find teacher Yogi Bastian (ID 24)
        $teacher = User::find(24);
        $this->assertNotNull($teacher, 'Teacher Yogi Bastian must exist.');

        // 2. Find exam UTS (ID 2)
        $ujian = Ujian::find(2);
        $this->assertNotNull($ujian, 'Exam UTS must exist.');
        $this->assertEquals($teacher->id, $ujian->guru_id, 'Exam must belong to Yogi Bastian.');

        // 3. Test Case 1: Invalid header file upload
        $csvHeaderInvalid = "Pertanyaan;Opsi A;Opsi B;Opsi D;Jawaban Benar;Bobot\nSiapa tokoh proklamator Indonesia?;Soekarno-Hatta;Soeharto;Megawati;A;2.0\n";
        $fileHeaderInvalid = UploadedFile::fake()->createWithContent('invalid_header.csv', $csvHeaderInvalid);

        $response = $this->actingAs($teacher)
            ->post(route('guru.soal.import-preview', $ujian->id), [
                'file_excel' => $fileHeaderInvalid
            ]);

        $response->assertStatus(422);
        $response->assertJson([
            'success' => false,
        ]);
        $this->assertStringContainsString('Format kolom Excel tidak sesuai template', $response->json('message'));

        // 4. Test Case 2: Invalid rows file upload
        $csvRowsInvalid = "Pertanyaan;Opsi A;Opsi B;Opsi C;Opsi D;Jawaban Benar;Bobot\nSiapa tokoh proklamator Indonesia?;Soekarno-Hatta;Soeharto;Gus Dur;Megawati;E;2.0\n;Kucing;Anjing;Gajah;Harimau;C;1.5\nBerapakah hasil dari 25 + 75?;90;95;100;105;C;xyz\n";
        $fileRowsInvalid = UploadedFile::fake()->createWithContent('invalid_rows.csv', $csvRowsInvalid);

        $response = $this->actingAs($teacher)
            ->post(route('guru.soal.import-preview', $ujian->id), [
                'file_excel' => $fileRowsInvalid
            ]);

        $response->assertStatus(422);
        $response->assertJson([
            'success' => false,
        ]);
        $errors = $response->json('errors');
        $this->assertCount(3, $errors);
        $this->assertStringContainsString('Baris 2: Jawaban Benar harus berupa A, B, C, atau D', $errors[0]);
        $this->assertStringContainsString('Baris 3: Pertanyaan tidak boleh kosong.', $errors[1]);
        $this->assertStringContainsString('Baris 4: Bobot harus berupa angka.', $errors[2]);

        // 5. Test Case 3: Valid file upload
        $csvValid = "Pertanyaan;Opsi A;Opsi B;Opsi C;Opsi D;Jawaban Benar;Bobot\nSiapa tokoh proklamator Indonesia?;Soekarno-Hatta;Soeharto;Gus Dur;Megawati;A;2.0\nBerapakah hasil dari 25 + 75?;90;95;100;105;C;\nHewan apa yang memiliki belalai?;Kucing;Anjing;Gajah;Harimau;C;1.5\n";
        $fileValid = UploadedFile::fake()->createWithContent('valid.csv', $csvValid);

        $response = $this->actingAs($teacher)
            ->post(route('guru.soal.import-preview', $ujian->id), [
                'file_excel' => $fileValid
            ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
        ]);
        
        $data = $response->json('data');
        $this->assertCount(3, $data);
        $this->assertEquals('Siapa tokoh proklamator Indonesia?', $data[0]['pertanyaan']);
        $this->assertEquals(2.0, $data[0]['bobot']);
        // Default bobot to 1.0 when empty
        $this->assertEquals(1.0, $data[1]['bobot']);
        $this->assertEquals('Hewan apa yang memiliki belalai?', $data[2]['pertanyaan']);
        $this->assertEquals(1.5, $data[2]['bobot']);

        // 6. Test Case 4: Save preview data to database
        $soalCountBefore = SoalUjian::where('ujian_id', $ujian->id)->count();

        $responseSave = $this->actingAs($teacher)
            ->postJson(route('guru.soal.import-save', $ujian->id), [
                'soal_list' => $data
            ]);

        $responseSave->assertStatus(200);
        $responseSave->assertJson([
            'success' => true,
        ]);

        $soalCountAfter = SoalUjian::where('ujian_id', $ujian->id)->count();
        $this->assertEquals($soalCountBefore + 3, $soalCountAfter, '3 new questions must be saved in database.');

        // Clean up database by removing the imported questions
        SoalUjian::where('ujian_id', $ujian->id)
            ->whereIn('pertanyaan', [
                'Siapa tokoh proklamator Indonesia?',
                'Berapakah hasil dari 25 + 75?',
                'Hewan apa yang memiliki belalai?'
            ])->delete();

        // 7. Security: Test unauthorized user cannot preview or save import
        $unauthorizedTeacher = User::factory()->create(['role' => 'guru']);

        $responseUnauthorized = $this->actingAs($unauthorizedTeacher)
            ->post(route('guru.soal.import-preview', $ujian->id), [
                'file_excel' => $fileValid
            ]);
        $responseUnauthorized->assertStatus(403);

        $responseUnauthorizedSave = $this->actingAs($unauthorizedTeacher)
            ->postJson(route('guru.soal.import-save', $ujian->id), [
                'soal_list' => $data
            ]);
        $responseUnauthorizedSave->assertStatus(403);

        // Delete unauthorized teacher
        $unauthorizedTeacher->delete();
    }
}
