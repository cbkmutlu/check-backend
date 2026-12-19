<?php

declare(strict_types=1);

use App\Core\Abstracts\Migration;

class procedure_directive extends Migration {
   public function up() {
      $this->database->query("CREATE TABLE IF NOT EXISTS `procedure_directive` (
         `id` INT AUTO_INCREMENT PRIMARY KEY,
         `procedure_id` INT NOT NULL DEFAULT 0,
         `source_id` INT NOT NULL DEFAULT 0,
         `no` INT NOT NULL,
         `order` INT NOT NULL DEFAULT 0,
         `application_method` VARCHAR(1000) DEFAULT NULL,
         `control_method` VARCHAR(1000) DEFAULT NULL
      )");

      $this->database->query("INSERT INTO `procedure_directive` (`procedure_id`, `source_id`, `no`, `application_method`, `control_method`) VALUES (
         1,
         1,
         2,
         'E2 vanasını kapatın ve kilitleyin. Yan sütunda gösterilen EKED ekipmanlarını kullanın.',
         'Kilitlenen enerji noktasının kontrolünü, cihazın çalıştırma butonuna basarak sağlayınız. İlgili cihaz çalışmayacaktır.'
      )");
   }

   public function down() {
      $this->database->query("DROP TABLE IF EXISTS `procedure_directive`");
   }
}
