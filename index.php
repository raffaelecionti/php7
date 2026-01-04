 <?php

 $password = readline("inserisci la tua password: /n");

 function checklenght($string){
    if(strlen($string) >= 8 ){
     return true;
    }
    echo "la password deve contenere almeno 8 caratteri /n";
    return false;
 }

 //  $firstrule = checklenght($password);
 //var_dump (firstrule);


 function checkUppercase($string){
    for ($i=0; $i < strlen($string); $i++) {
        if(ctype_upper($string[$i])){
            return true;
        }
    }
    echo "la password deve contenere almeno una lettera maiuscola /n";
    return false;
 }

 //$secondrule = checkUppercase($password);
 //var_dump ($secondrule);






  function checkNumber($string){
    for ($i=0; $i < strlen($string); $i++) {
        if (is_numeric($string[$i])){
            return true;
        }
    }
    echo "la password deve contenere almeo un numero /n";
    return false;
 }

 //$thirdrule = checkNumber($password);
 //var_dump ($thirdrule);


  function checkSpecial($string){
    $specialChars = ['!', '@', '?', '$'];
    for ($i=0; $i < strlen($string); $i++){
        if ( in_array($string[$i], $specialChars)){
            return true;
        }
    }
    echo 'la password deve contenere un carattere speciale /n';
    return false;
  }



// $fourthrule = checkSpecial($password);
// var_dump ($fourthrule);


function checkPassword($string){
    $firstrule = checklenght($string);
    $secondrule = checkUppercase($string);
    $thirdrule = checkNumber($string);
    $fourthrule = checkSpecial($string);

    if($firstrule && $secondrule && $thirdrule && $fourthrule){
        echo 'la password è valida /n';
    }
    return $firstrule && $secondrule && $thirdrule && $fourthrule;
}


//var_dump(checkPassword($password));

do{
$password = readline('inserisci la tua pasword: /n');
}
while (!checkPassword($password));