<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>
    @if ($is_albanian)
        @if ($is_male) I @else E @endif dashur {{ $name }},<br><br>
        Kolegji Universitar "WBU" të uron gëzuar ditëlindjen!<br><br>
        Sa më shumë sukses në jetën akademike dhe profesionale!
    @else
        Dear {{ $name }},<br><br>
        WESTERN BALKANS University wishes you a happy birthday!<br><br>
        Wishing you much success in your academic and professional life!
    @endif
</body>
</html>
