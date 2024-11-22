## What you need to download:
- XAMPP (enable Apache, SQL)
  - Be sure to not have any other SQL software enabled becasue it will cause issues with the XAMPP SQL)
- Socket.io (WebSocket for the messaging feature, will not work without it)
- Node.js
- JavaScript
- VS CODE

## Extensions for VS CODE:
- Live Server
- Java
- Extension Pack for Java
- HTML/CSS Support
- HTML Format
- Prettier (not necessary, just to make the source code look better)
- Node.js
- VS Code for Node.js
- JavaScript and Type Script Nightly
- PHP by Devsense 
- PHP Debug

## Instructions
- Launch XAMPP and create a database called "businessdb". In businessdb go to the SQL tab and copy and paste the contents from "TABLES FOR THE PLAN.txt" then click "Go". The database has been created.
- In VS CODE select "open folder", navigate to xampp, then htdocs, right click to create a new folder called "website" in htdocs.
- Download all the files from the main branch and move them into the "website" folder you just created.
- IMPORTANT: Make sure that the files you move over are strictly in the "website" folder and not in another folder within "website"
- With XAMPP Apache and MySQL running, open a browser and navigate to localhost/website/signup.php. From there create an account, login and get to planning.
