<?php

declare(strict_types=1);

use App\Core\Abstracts\Migration;

class method extends Migration {
   public function up() {
      $this->database->query("CREATE TABLE IF NOT EXISTS `method` (
         `id` INT AUTO_INCREMENT PRIMARY KEY,
         `company_id` INT NOT NULL DEFAULT 0,
         `content` VARCHAR(1000) DEFAULT NULL,
         `type` SMALLINT NOT NULL DEFAULT 0,
         {$this->defaults()}
      )");

      $this->database->query("INSERT INTO `method` (`company_id`, `content`, `type`) VALUES
         (1, '{1} vanasını kapatın ve kilitleyin. Yan sütunda gösterilen EKED ekipmanlarını kullanın.', 300),
         (1, '{1} noktasındaki pako şalteri kapatın ve kilitleyin. Yan sütunda gösterilen EKED ekipmanlarını kullanın.', 300),
         (1, '{1} noktasındaki şalteri kapatın ve kilitleyin. Yan sütunda gösterilen EKED ekipmanlarını kullanın.', 300),
         (1, '{1} noktasındaki şalteri kapatın ve kilitleyin. Dijital multimetre kullanarak enerji olup olmadığını kontrol edin. Yan sütunda gösterilen EKED ekipmanlarını kullanın.', 300),
         (1, '{1} vanasını açma yönünde hareket ettirmeye çalışın. Vana açılmayacaktır.', 301),
         (1, 'Kilitlenen enerji noktasının kontrolünü, cihazın çalıştırma butonuna basarak sağlayınız. İlgili cihaz çalışmayacaktır.', 301)
      ");
   }

   public function down() {
      $this->database->query("DROP TABLE IF EXISTS `method`");
   }
}
