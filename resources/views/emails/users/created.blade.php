<h2>Yeni kullanıcı hesabı oluşturuldu</h2>
<p>Yönetim panelinde yeni bir kullanıcı hesabı oluşturuldu.</p>
<table cellpadding="8" cellspacing="0" border="1" style="border-collapse:collapse;border-color:#ddd">
    <tr><th align="left">Ad soyad</th><td>{{ $user->name }}</td></tr>
    <tr><th align="left">E-posta</th><td>{{ $user->email }}</td></tr>
    <tr><th align="left">Rol</th><td>{{ $user->roleLabel() }}</td></tr>
    @if($createdBy)<tr><th align="left">Oluşturan</th><td>{{ $createdBy->name }}</td></tr>@endif
</table>
<p style="color:#666;font-size:12px">Bu e-posta KysLab yönetim paneli tarafından otomatik gönderilmiştir.</p>
