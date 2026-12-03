<?php


// function createNoDupesFiles(){
//     $InputArray = explode("\n",file_get_contents("TrainingInput.txt"));
//     $NoDuplicate = array_unique($InputArray);  
//     $noDupeFile = fopen("NoDupesTraining.txt","w");

//     $i = 0;
//     while($i < count($NoDuplicate)){
//         $txt = $NoDuplicate[$i];
//         fwrite($noDupeFile,$txt);
//         $i++;
//     }
//     fclose($noDupeFile);
// }

// createNoDupesFiles();


function createArrayFromInput(){
    $outputFile = fopen("Output.txt","w");
    $InputArray = file("Input.txt");
    $NoDuplicate = array_unique($InputArray); 
    for($i = 0; $i < count($NoDuplicate); $i++){
        $counter = 0;

        for($j = 0; $j < count($InputArray); $j++){
            sleep(0.25);
            if (isset($InputArray[$j]) === isset($NoDuplicate[$i])){
                if($InputArray[$j] == $NoDuplicate[$i]){$counter++;}
            }      
        }

        $output = "$NoDuplicate[$i] : $counter \n";
        fwrite($outputFile,$output);
    }
    fclose($outputFile);
};

createArrayFromInput();