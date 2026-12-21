<?php

namespace Database\Seeders;

use App\Models\ManagedForm;
use Illuminate\Database\Seeder;

class ManagedFormsSeeder extends Seeder
{
    public function run(): void
    {
        $defaults = config('forms.default_recipients', []);
        $success = 'Formunuz başarıyla gönderildi. Teşekkür ederiz.';

        ManagedForm::firstOrCreate(['slug' => 'iletisim'], [
            'name' => 'İletişim',
            'page_title' => 'İletişim',
            'description' => 'Mesajınızı iletmek için aşağıdaki formu doldurabilirsiniz.',
            'success_message' => $success,
            'fields' => [
                ['name'=>'adiniz','label'=>'Adınız','type'=>'text','required'=>true,'placeholder'=>'Adınız','help_text'=>'','options'=>[],'multiple'=>false,'consent_url'=>''],
                ['name'=>'mail_adresiniz','label'=>'Mail Adresiniz','type'=>'email','required'=>true,'placeholder'=>'ornek@firma.com','help_text'=>'','options'=>[],'multiple'=>false,'consent_url'=>''],
                ['name'=>'mesajiniz','label'=>'Mesajınız','type'=>'textarea','required'=>true,'placeholder'=>'Mesajınızı yazın','help_text'=>'','options'=>[],'multiple'=>false,'consent_url'=>''],
                ['name'=>'kvkk_onay','label'=>'KVKK ve Aydınlatma Metnini Okudum Onaylıyorum.','type'=>'consent','required'=>true,'placeholder'=>'','help_text'=>'KVKK - Aydınlatma Metni','options'=>[],'multiple'=>false,'consent_url'=>''],
            ],
            'notification_emails' => $defaults,
            'notification_email_subject' => 'Yeni iletişim formu mesajı',
            'notification_include_data' => false,
            'autoresponder_enabled' => false,
            'is_active' => true,
        ]);

        ManagedForm::firstOrCreate(['slug' => 'musteri-sikayeti-bildirim-formu'], [
            'name' => 'Müşteri Şikâyeti Bildirim Formu',
            'page_title' => 'MÜŞTERİ ŞİKAYETİ BİLDİRİM FORMU',
            'description' => 'Şikâyet bildiriminizi iletin. İletişim bilgileri, sizinle nasıl iletişim kurulmasını istediğinize göre isteğe bağlıdır.',
            'success_message' => 'Şikâyet bildiriminiz alınmıştır. Teşekkür ederiz.',
            'fields' => [
                ['name'=>'sikayetci_bilgileri','label'=>'Şikayetçi Bilgileri','type'=>'section','required'=>false,'placeholder'=>'','help_text'=>'','options'=>[],'multiple'=>false,'consent_url'=>''],
                ['name'=>'sikayet_detayi','label'=>'Şikâyetiniz','type'=>'textarea','required'=>true,'placeholder'=>'Şikâyetinizi açıklayın','help_text'=>'','options'=>[],'multiple'=>false,'consent_url'=>''],
                ['name'=>'iletisim_bilgileri','label'=>'İletişim Bilgileri','type'=>'section','required'=>false,'placeholder'=>'','help_text'=>'Lütfen sizinle nasıl iletişime geçilmesini istediğinize göre gerekli bilgileri sağlayın; bu bölümün doldurulması zorunlu değildir.','options'=>[],'multiple'=>false,'consent_url'=>''],
                ['name'=>'ad_soyad','label'=>'Adınız Soyadınız','type'=>'text','required'=>false,'placeholder'=>'','help_text'=>'','options'=>[],'multiple'=>false,'consent_url'=>''],
                ['name'=>'email','label'=>'E-posta adresiniz','type'=>'email','required'=>false,'placeholder'=>'','help_text'=>'','options'=>[],'multiple'=>false,'consent_url'=>''],
                ['name'=>'telefon','label'=>'Telefon numaranız','type'=>'tel','required'=>false,'placeholder'=>'','help_text'=>'','options'=>[],'multiple'=>false,'consent_url'=>''],
                ['name'=>'ek_dosya','label'=>'Yüklemek için tıklayın veya dosyayı bu alana sürükleyin.','type'=>'file','required'=>false,'placeholder'=>'','help_text'=>'İzin verilen dosya türleri ve boyut sınırı form sisteminde belirtilir.','options'=>[],'multiple'=>true,'consent_url'=>''],
            ],
            'notification_emails' => $defaults,
            'notification_email_subject' => 'Yeni müşteri şikâyeti bildirimi',
            'notification_include_data' => false,
            'autoresponder_enabled' => false,
            'is_active' => true,
        ]);

        ManagedForm::firstOrCreate(['slug' => 'anket'], [
            'name' => 'Müşteri Memnuniyeti Anket Formu',
            'page_title' => 'Müşteri Memnuniyeti Anket Formu',
            'description' => "Sayın Firma Yetkilisi,\n\nAkademi Çevre A.Ş. hizmetlerimizi geliştirmek ve müşteri memnuniyetini artırmak için görüşlerinizi rica eder. Lütfen 1 (Çok kötü) ile 5 (Çok iyi) arasında değerlendiriniz.",
            'success_message' => 'Anket yanıtınız alınmıştır. Katkınız için teşekkür ederiz.',
            'fields' => [
                ['name'=>'genel_memnuniyet','label'=>'Hizmetlerimizden genel memnuniyet puanınız','type'=>'radio','required'=>true,'placeholder'=>'','help_text'=>'1 en olumsuz, 5 en olumlu değerlendirmedir.','options'=>['1 - ÇOK KÖTÜ','2 - KÖTÜ','3 - ORTA','4 - İYİ','5 - ÇOK İYİ'],'multiple'=>false,'consent_url'=>''],
                ['name'=>'gorus_oneriler','label'=>'Görüş ve önerileriniz','type'=>'textarea','required'=>false,'placeholder'=>'','help_text'=>'İsteğe bağlı','options'=>[],'multiple'=>false,'consent_url'=>''],
            ],
            'notification_emails' => $defaults,
            'notification_email_subject' => 'Yeni müşteri memnuniyeti anket yanıtı',
            'notification_include_data' => false,
            'autoresponder_enabled' => false,
            'is_active' => true,
        ]);
    }
}
