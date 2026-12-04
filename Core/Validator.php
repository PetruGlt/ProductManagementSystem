<?php

namespace Core;

class Validator
{
    public static function name($str, $min=3, $max=100){
        $name = trim($str);
        return strlen($name) >= $min && strlen($name)<=$max;
    }

    public static function description($str, $min=20, $max=1000){
        $desc = trim($str);

        return (strlen($desc) >= $min && strlen($desc)<=$max ) ?? false;
    }
    public static function value($val, $min=0, $max=INF){
        $val = trim($val);
        return $val <= $max && $val >= $min;
    }

    public static function available_date($date){
        $date = trim($date);
        $date = explode('-', $date);

        if (!count($date) !== 3) return false;

        $year = (int)$date[0];
        $month = (int)$date[1];
        $day = (int)$date[2];
//        echo checkdate($month, $day, $year);
//        echo $year;
//        echo self::value($year,2026, 2030) ?  'ok' : 'not ok';
        return checkdate($month, $day, $year) && self::value($year,2020, 2030);
    }

    // $unique=false -> The same photo can be used by multiple products (default)
    public static function uploaded_file($target_file, $acceptedTypes = ['png', 'jpeg', 'jpg'], $unique = false){

        $imageFileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));

        if(isset($_POST["submit"])) {
            $check = getimagesize($_FILES["image_path"]["tmp_name"]);
            if($check === false) {
                return "File is not an image.";
            }
        }

        $check = false;
        foreach ($acceptedTypes as $type){
            if ($imageFileType == $type ) {
                $check= true;
            }
        }
        if(!$check){
            return "Invalid file type.";
        }

        if ($unique && file_exists($target_file)) {
            return "File already exists.";
        }

        return false;
    }
}