1. Why does this many-to-many design use three tables instead of putting one `bird_id` in `bird_images`?
It is important that a bird can be connected to multiple images, and that an image can be connected to multiple birds. For the former, it is very helpful to have multiple images of a bird, especially since many birds look very different between male and female. For the latter, it is helpful to connect an image to multiple birds in the case that the image features multiple species of bird in it.

2. What happens to the links, image records, and physical JPEG files when a species record is deleted?
When a species record is deleted, links are removed, but image records and JPEGs are not.

3. What does the PDO DSN contain, and why is `Database::$connection` static?
The DSN (Data Source Name) contains: the hostname, the port number, the database name, the username, and the password. It also includes a Unix socket and charset, but we don't worry about that.
`Database::$connection` is static because it does not need to be tied to any specific Database instance.

4. What is the difference betweeen `query()` and `fetchColumn()` in the count example?
`query()` simply queries the database with the given MySQL statement. `fetchColumn(0)` retrieves a column from the next result row. In the count example, this one column is the output of the COUNT MySQL statement.

Counts:
- birds: 8
- bird_images: 17
- bird_image_links: 18
