<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Grazie per la registrazione</title>
  </head>
  <body>
    <style>
        :root{
    --blue:rgb(18, 39, 70);
    --sil:rgb(146, 158, 170);
    --wh:rgb(214, 214, 214);
}
body{
    background-color: var(--blue);
}
h1{
    font-family: "Orbitron", sans-serif;
    font-optical-sizing: auto;
    font-weight: 700;
    font-style: normal;
    color: var(--wh);
    text-align: center;
    text-shadow: 2px 2px 4px var(--wh);
    font-size:100px ;
    font-weight: normal;
}
h3{
   font-family: "Orbitron", sans-serif;
    font-optical-sizing: auto;
    font-weight: 400;
    font-style: normal;
    color: var(--wh);
    text-align: center; 
    font-size:50px ;
    font-weight: normal;
}
p,a,li{
    font-family: "Orbitron", sans-serif;
    font-optical-sizing: auto;
    font-weight: 400;
    font-style: normal;
    color:var(--wh)
}


    </style>
    <h1 class="img">Benvenuto in U.GAME </h1>
    <h3>Grazie{{$registerMail["name"]}} ,per esserti registrato!</h3>

    <p>Unisciti ai tuoi amici per concquistare l'universo, queste sono le tue credenziali:</p>
    <ul>
        <li>Nome Utente:{{$registerMail["name"]}}</li>
        <li>E-mail:{{$registerMail["mail"]}}</li>
        <li>Password primo accesso: dnaonidoa10"(ricorda di cambiarla)"</li>
    </ul>
  </body>
</html>