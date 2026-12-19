<?php

declare(strict_types=1);

use App\Core\Abstracts\Migration;

class source extends Migration {
   public function up() {
      $this->database->query("CREATE TABLE IF NOT EXISTS `source` (
         `id` INT AUTO_INCREMENT PRIMARY KEY,
         `name` VARCHAR(155) NOT NULL,
         `abbr` VARCHAR(55) NOT NULL,
         `image` VARCHAR(255) NULL DEFAULT NULL,
         `color` VARCHAR(55) NULL DEFAULT NULL,
         `order` INT NOT NULL DEFAULT 0,
         {$this->defaults()}
      )");

      $this->database->query("INSERT INTO `source` (`name`, `abbr`, `image`, `color`, `order`) VALUES
         ('Elektrik', 'E', 'source/electric.invert.png', '#FF0000', 1),
         ('Buhar', 'B', 'source/steam.invert.png', '#FFA500', 2),
         ('Hidrolik', 'H', 'source/hydraulic.invert.png', '#A52A2A', 3),
         ('Pnömatik', 'P', 'source/pneumatic.invert.png', '#0000FF', 4),
         ('Gaz', 'G', 'source/gas.invert.png', '#800080', 5),
         ('Kimyasal', 'K', 'source/chemical.invert.png', '#00AAAA', 6),
         ('Kinetik', 'K', 'source/kinetic.invert.png', '#808080', 7),
         ('Vana', 'V', 'source/valf.invert.png', '#FFFFFF', 8),
         ('Su', 'S', 'source/water.invert.png', '#00AA00', 9)
      ");
   }

   public function down() {
      $this->database->query("DROP TABLE IF EXISTS `source`");
   }
}
