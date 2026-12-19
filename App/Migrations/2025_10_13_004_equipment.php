<?php

declare(strict_types=1);

use App\Core\Abstracts\Migration;

class equipment extends Migration {
   public function up() {
      $this->database->query("CREATE TABLE IF NOT EXISTS `equipment` (
         `id` INT AUTO_INCREMENT PRIMARY KEY,
         `company_id` INT NOT NULL DEFAULT 0,
         `name` VARCHAR(155) NOT NULL,
         `description` VARCHAR(255) NULL DEFAULT NULL,
         `image` VARCHAR(255) NULL DEFAULT NULL,
         {$this->defaults()}
      )");

      $this->database->query("INSERT INTO `equipment` (`company_id`, `name`, `description`, `image`) VALUES
         (1, 'Devre Kesici ABB', 'Açıklama1', 'equipment/1.jpg'),
         (1, 'Kablolu Kilit', 'Açıklama2', 'equipment/2.jpg')
      ");
   }

   public function down() {
      $this->database->query("DROP TABLE IF EXISTS `equipment`");
   }
}
