<?php

namespace Tests\Feature;

use App\Mail\ContactMessageMail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ContactFormTest extends TestCase
{
    use RefreshDatabase;

    public function test_contact_form_requires_real_mailer_configuration(): void
    {
        config([
            'mail.default' => 'log',
        ]);

        $response = $this->from(route('contact'))->post(route('contact.send'), [
            'nama' => 'Pengunjung',
            'email' => 'pengunjung@example.com',
            'whatsapp' => '08123456789',
            'topik' => 'donasi',
            'pesan' => 'Saya ingin bertanya mengenai donasi program masjid.',
        ]);

        $response->assertRedirect(route('contact'));
        $response->assertSessionHas('error');
    }

    public function test_contact_form_sends_email_when_mailer_is_ready(): void
    {
        Mail::fake();

        config([
            'mail.default' => 'smtp',
            'contact.recipient.address' => 'sekretariat@example.com',
            'contact.recipient.name' => 'Sekretariat Masjid',
        ]);

        $response = $this->from(route('contact'))->post(route('contact.send'), [
            'nama' => 'Pengunjung',
            'email' => 'pengunjung@example.com',
            'whatsapp' => '08123456789',
            'topik' => 'donasi',
            'pesan' => 'Saya ingin bertanya mengenai donasi program masjid.',
        ]);

        $response->assertRedirect(route('contact'));
        $response->assertSessionHas('success');

        Mail::assertSent(ContactMessageMail::class, function (ContactMessageMail $mail): bool {
            return $mail->messageData['nama'] === 'Pengunjung'
                && $mail->messageData['topik'] === 'donasi'
                && $mail->messageData['email'] === 'pengunjung@example.com';
        });
    }
}
