<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sertifikat</title>
  <style>
    @font-face {
      font-family: 'adobeclean';
      font-style: normal;
      font-weight: 500;
      src: url('{{asset("assets/fonts/AdobeClean-Regular.ttf")}}');
    }
    @font-face {
      font-family: 'adobeclean';
      font-weight: 700;
      src: url('{{asset("assets/fonts/AdobeClean-Bold.ttf")}}');
    }
    @font-face {
      font-family: 'adobeclean';
      font-weight: 900;
      src: url('{{asset("assets/fonts/AdobeClean-ExtraBold.ttf")}}');
    }
    body{
        transform: scale(0.99);
        transform-origin: top center;
        background-image: url('{{$sertifikat}}');
        background-size:contain;
        background-repeat: no-repeat;
        background-position: center;
        object-fit: contain;
        color: rgb(56, 55, 55);
    }
    .nomor,.name{
        text-align: center;
        font-size: 20px;

    }
    .nomor{
        margin-top: 14.5%;
        font-weight: 600;
    }
    .name{
        margin-top: 4%;
        font-size: 24px;
        font-weight: 800;
    }
  </style>
</head>
<body>
    <div class="nomor">
        <span>NO. {{$data['nomor']}}</span>
    </div>
  <div class="name">
    <span>{{$data['name']}}</span>
  </div>
</body>
</html>