Assignment 10 - Update and Delete
Purpose: To integrate the Update and Delete parts of CRUD onto the Bird database.
Bird::update() does the updating (changing existing records)
Bird::delete() does the deleting (removing existing records)

bird_edit.php has an if statement which checks for GET vs POST information. On page load, it GETs the proper information to load the bird. However, it is only once the user has filled out the form and submitted a POST request that it is updated.
bird_delete.php is similar. It uses GET on page load to pull up the bird and ask for user confirmation. Then, once the user submits a POST, it deletes the data.

WHERE id = :id is important so you don't accidentally delete every single bird. Every id should be unique, so this way it won't delete more than one bird.

As for Git branch workflow: instead of dev-update-delete, I just called this branch asgn10. This makes more sense for me, since all my other branches have been named after the assignment number. I committed after notable sections were completed, such as once I finished bird_edit and bird_delete.

To run this, add your own db_credentials.php that links to your own local database, put these files in XAMPP or similar, and get it up and running! Maybe it'll be different, it varies depending on local environment.

Check my moodle submission for github and hosted URLs!
