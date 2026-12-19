<?php

declare(strict_types=1);

use App\Core\Abstracts\Migration;

class employee extends Migration {
   public function up() {
      $this->database->query("CREATE TABLE IF NOT EXISTS `employee` (
         `id` INT AUTO_INCREMENT PRIMARY KEY,
         `company_id` INT NOT NULL DEFAULT 0,
         `name` VARCHAR(155) NOT NULL,
         `surname` VARCHAR(155) NOT NULL,
         `title` VARCHAR(255) NULL DEFAULT NULL,
         `type` SMALLINT NOT NULL DEFAULT 0,
         {$this->defaults()}
      )");

      $this->database->query("INSERT INTO `employee` (`company_id`, `name`, `surname`, `title`, `type`) VALUES
         (1, 'Onaylayan1', 'Test1', 'OnaylayanUnvan1', 100),
         (1, 'Onaylayan2', 'Test2', 'OnaylayanUnvan2', 100),
         (1, 'Hazırlayan1', 'Test3', 'HazırlayanUnvan1', 101),
         (1, 'Hazırlayan2', 'Test4', 'HazırlayanUnvan2', 101),
         (1, 'Sorumlu1', 'Test5', 'SorumluUnvan1', 102),
         (1, 'Sorumlu2', 'Test6', 'SorumluUnvan2', 102)
      ");
   }

   public function down() {
      $this->database->query("DROP TABLE IF EXISTS `employee`");
   }
}
