<!doctype html>
<html lang="fr">

<head>
  <meta charset="utf-8">
  <title>Signature</title>
  <link rel="stylesheet" href="style.css">
  <script src="script.js"></script>
  <style>
    body {
      align-items: center;
      background-color: #000;
      display: flex;
      flex-direction: column;
      justify-content: center;
      min-height: 100svh;
    }

    .form {
      background-color: #15172b;
      border-radius: 20px;
      box-sizing: border-box;
      height: 670px;
      padding: 20px;
      width: 320px;
    }

    .title {
      color: #eee;
      font-family: sans-serif;
      font-size: 36px;
      font-weight: 600;
      margin-top: 30px;
      text-align: center;
    }

    .subtitle {
      color: #eee;
      font-family: sans-serif;
      font-size: 16px;
      font-weight: 600;
      margin-top: 10px;
      text-align: center;
    }

    .input-container {
      height: 50px;
      position: relative;
      width: 100%;
    }

    .ic1 {
      margin-top: 40px;
    }

    .ic2 {
      margin-top: 30px;
    }

    .input {
      background-color: #303245;
      border-radius: 12px;
      border: 0;
      box-sizing: border-box;
      color: #eee;
      font-size: 18px;
      height: 100%;
      outline: 0;
      padding: 4px 20px 0;
      width: 100%;
    }

    .cut {
      background-color: #15172b;
      border-radius: 10px;
      height: 20px;
      left: 20px;
      position: absolute;
      top: -20px;
      transform: translateY(0);
      transition: transform 200ms;
      width: 120px;  /*76 */ 
    }

    .cut-short {
      width: 50px;
    }

    .cut-long {
      width: 190px;
    }

    .input:focus~.cut,
    .input:not(:placeholder-shown)~.cut {
      transform: translateY(8px);
    }

    .placeholder {
      color: #65657b;
      font-family: sans-serif;
      left: 20px;
      line-height: 14px;
      pointer-events: none;
      position: absolute;
      transform-origin: 0 50%;
      transition: transform 200ms, color 200ms;
      top: 20px;
    }

    .input:focus~.placeholder,
    .input:not(:placeholder-shown)~.placeholder {
      transform: translateY(-30px) translateX(10px) scale(0.75);
    }

    .input:not(:placeholder-shown)~.placeholder {
      color: #808097;
    }

    .input:focus~.placeholder {
      color: #FFB266;
    }

    .submit {
      background-color: #FFB266;
      border-radius: 12px;
      border: 0;
      box-sizing: border-box;
      color: #eee;
      cursor: pointer;
      font-size: 18px;
      height: 50px;
      margin-top: 38px;
      outline: 0;
      text-align: center;
      width: 100%;
    }

    .submit:active {
      background-color: #06b;
    }

    .voodoo {
      color: #ffffff;
      text-align: center;
      margin-top: 20px;
      font-size: 10px;
      font-family: sans-serif;
     
    }

    .logout {
      color: #dc2f55;
      text-decoration: none;

    }

    .logout:hover {

      color: rgb(182, 6, 44);
      text-decoration: underline;

    }

    .LogoAdenka{
      width: 200px;
     
      
    }
    .monLogo{
      margin-bottom: 5rem;
    }


    
  </style>

</head>

<body>
  <div class="monLogo">
    <img src="logo_blanc.png" alt="" class="LogoAdenka">
  </div>
  <!-- Le reste du contenu -->
  <form method="POST" action="signature.php">
    <div class="form">
      <div class="subtitle">Bienvenue chez Adenka !</div>
      <div class="subtitle">Créons votre signature</div>
      <div class="input-container ic1">
        <input id="firstname" class="input" type="text" placeholder=" " name="nom" required />
        <div class="cut"></div>
        <label for="firstname" class="placeholder">Prénoms et Nom</label>
      </div>
      <div class="input-container ic2">
        <input id="fonction" class="input" type="text" placeholder=" " name="fonction" required />
        <div class="cut"></div>
        <label for="fonction" class="placeholder">Fonction</label>
      </div>
      <div class="input-container ic2">
        <input id="contact" class="input" type="text" placeholder=" " name="contact" required />
        <div class="cut cut-long"></div>
        <label for="contact" class="placeholder">Contact +225 00 00 00 00 00</label>
      </div>
      <div class="input-container ic2">
        <input id="portable" class="input" type="text" placeholder=" " name="tel" required/>
        <div class="cut cut-long"></div>
        <label for="portable" class="placeholder">Tel Portable +225 00 00 00 00 00</label>
      </div>

      <div class="input-container ic2">
        <input id="email" class="input" type="text" placeholder=" " name="email" required />
        <div class="cut cut-short"></div>
        <label for="email" class="placeholder">Email</>
      </div>
      <button type="text" class="submit">Valider</button>
      <div>
        <p class="voodoo">By VOODOO</p>
      </div>
    </div>
  </form>



</body>

</html>