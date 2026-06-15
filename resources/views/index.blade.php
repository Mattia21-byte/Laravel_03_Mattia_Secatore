<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <!-- custom css -->
    <link rel="stylesheet" href="custom-css/style.css">
  </head>
  <body>
    <h1>Blog Caccia e Pesca</h1>
    
    @foreach($articles as $article)
    <h2>{{ $article['title'] }}</h2>
    <p class="category"><strong>Categoria:</strong> {{ $article['category'] }}</p>
    <img src="{{$article['image']}}" alt="{{$article['title']}}" >
    <p>{{ $article['description'] }}</p>
    <a href="{{route('detail', ['id' => $article['id']])}}">Vai al Dettaglio</a>
    @endforeach
    
    
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>