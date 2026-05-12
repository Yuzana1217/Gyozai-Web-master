function sendEmail() {

    if (confirm('パスワードをメールで送信します。よろしいですか？')) {
        $.ajax({
            method: 'POST',
            url: '/send_password',
            dataType: 'json',
            data: {
                '_token' : $('meta[name="csrf-token"]').attr('content')
            }
        }).done(function (data) {
            alert('パスワードを送信しました。メールを確認してください。');
        }).fail(function(data) {
            alert('パスワードの送信に失敗しました。');
        });
    }

}
