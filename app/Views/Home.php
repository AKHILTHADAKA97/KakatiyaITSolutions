<?= $this->extend('includes/main') ?>

<?= $this->section('content') ?>



<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>16:9 Section</title>
  <style>
    body {
      margin: 0;
      background: black;
      display: flex;
      justify-content: center;
      overflow:hidden;
    }

    section.hero {
      width: 100vw;
     height: 100vh;
    
background:black;
      background-image:
        url("https://assets.codepen.io/13471/abstract-light.jpg"),
        linear-gradient(in oklab to right, #97f146 50%, #e79797 75%);

      background-size: cover;
      background-position: center;
      background-blend-mode: hard-light;

      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      text-align: center;
    }

    h1 {
      font-size: clamp(1.5rem, 4vw, 3rem);
    }
  </style>
</head>
<body>

  <section class="hero">
   
  </section>

</body>
</html>


<?= $this->endSection() ?>

