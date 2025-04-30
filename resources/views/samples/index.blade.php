<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
    <link rel="stylesheet" href="{{asset('assets/css/easymde.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/font-awesome.min.css')}}">
    <script src="{{asset('assets/js/easymde.min.js')}}"></script>
</head>
<body>

  <div>
    <textarea name="" id="textEditor"></textarea>
  </div>
  
  <script>
          const mde=  new EasyMDE({
          element: document.querySelector('#textEditor'),
          spellChecker: false
        });

        const markdown = `# ecercrecvrev 
![gambar](https://png.pngtree.com/png-vector/20230531/ourmid/pngtree-boy-s-face-outline-coloring-page-vector-png-image_6787401.png)

![Image](http://localhost/assets/asosiasi/01jt26ysa01mmjpcar1bwc784s/P5mGnqTLgOOKr8UUOSXLfbm8YaRknza3huSZe8uM.png)

![Image](http://localhost/assets/asosiasi/01jt26ysa01mmjpcar1bwc784s/JCINML32b7wBCwtY7fEhL1syMZy1WoFfS6N6d0D9.png)`

mde.value(markdown)

  </script>
</body>
</html>