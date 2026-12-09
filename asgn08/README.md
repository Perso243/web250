The purpose of this project is working on active record directories.
Folder map:
  index.php
  private
  -> classes
  public
  -> images

I refactored/made a new PDO using the fancy new bird object stuff. I removed the old `$database` variable in the process. I also made `$bird_count` use the new find_all() method. I didn't change `$image_count` or `$link_count`'s process since we only have one for the bird table.

I'm tired so I'm sorry if this summary/readme feels barebones. The code should all work.
