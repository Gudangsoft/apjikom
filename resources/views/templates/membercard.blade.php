@php

[$width,$height]=Utils::pictureSize('membercard');
[$avatarWidth,$avatarHeight]=Utils::pictureSIze('avatar')

@endphp

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kartu anggota</title>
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
      font-family: 'adobeclean';
      width: {{$width}}px;
      height: {{$height}}px;
      transform: scale(0.99);
      transform-origin: top left;
      background-image: url('{{$membercard}}');
      background-repeat: no-repeat;
    }
    .card{
      position: absolute;
      top: 220px;
      width: 100%;
      margin: 0 8px;
    }
    p{
      margin: 0;
      padding: 0;
    }
    .detail-header{
      display: block;
      width: 100%;
      text-align: center;
      padding: 0px;
      margin: 0px;
      font-size: 34px;
      font-weight: 900;
      color: rgb(49, 49, 49);
      line-height:0.8;
    }
    .avatar{
      float: left;
    }
    .avatar-image{
        object-fit: contain;
        width: {{$avatarWidth-20}}px;
        height: {{$avatarHeight-20}}px;
    }
    .detail-member{
      float: left;
      width: 73%;
      margin: 2px 0;
    }
    .detail-field{
      color: rgb(56, 55, 55);
      font-size: 22px;
      font-weight:700;
      padding: 0 20px;
    }
    td{
      padding: 0;
    }
    td span{
      line-height: 0.8;
    }
  </style>
</head>
<body>
  <div class="card" x-data>
    <!--avatar-->
    <div class="avatar">
      <img  src="{{$avatar?:asset('assets/placeholders/avatar.png')}}" alt="">
    </div>

    <!--Detail-member-->
    <div class="detail-member">
      
      <div>
        <span class="detail-header">KARTU TANDA ANGGOTA</span>
      </div>

      <div class="detail-field">
        <table>
          @foreach($data as $key=>$value)
          <tr>
            <td style="vertical-align: text-top;"><span>{{$key}}</span></td>
            <td>
              <table>
                <tr>
                  <td style="vertical-align: text-top"><span style="margin: 0 8px;">:</span></td>
                  <td><span>{{$value}}</span></td>
                </tr>
              </table>
            </td>
          </tr>
          @endforeach
        </table>
      </div>
    </div>
  </div>
</body>
</html>