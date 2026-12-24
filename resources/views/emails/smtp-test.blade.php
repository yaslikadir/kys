<h2>KysLab SMTP bağlantısı başarılı</h2>
<p>Bu e-posta, KysLab yönetim panelindeki SMTP ayarlarının çalıştığını doğrulamak için gönderildi.</p>
<p><strong>Gönderen kullanıcı:</strong> {{ $sender->name }} ({{ $sender->email }})</p>
<p><strong>Gönderim zamanı:</strong> {{ now()->format('d.m.Y H:i:s') }}</p>
<p style="color:#666;font-size:12px">Bu e-posta KysLab tarafından otomatik gönderilmiştir.</p>
