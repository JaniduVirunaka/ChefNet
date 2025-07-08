<?php  
 //Database connectivity  
 include '../user profile crud/Connection.php';
 ?>  
 <!DOCTYPE html>  
 <html>  
 <head>  
      <meta charset="utf-8">  
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>Admin Dashboard</title>  
      <style type="text/css">  
          body {
               font-family: Arial, sans-serif;
               margin: 0;
               padding: 0;
          }
          .container {
               max-width: 1200px;
               margin: 20px auto;
               padding: 0 20px;
          }
          h1 {
               text-align: center;
          }
          table {
               width: 100%;
               border-collapse: collapse;
               margin-top: 20px;
               overflow-y: auto;
          }
          th, td {
               border: 1px solid #ddd;
               padding: 8px;
               text-align: left;
          }
          th {
               background-color: #ddd;
          }
          tr:nth-child(even) {
          background-color: #f2f2f2;
          }
          tr:hover {
          background-color: #ddd;
          }
     
          .recipe-instructions {
               width: 100%;
               height: 100px;
               resize: vertical; 
          }
     
      </style>  
 </head>  
 <body>  
 <div class="container">  
     <h1>Recipe Approval Dashboard</h1>
      <table>  
          <thead>
           <tr>  
                <th>No.</th> 
                <th>Author</th>  
                <th>Position</th> 
                <th>Recipe name</th> 
                <th>Category</th>
                <th>Ingredients</th>  
                <th>Instructions</th>  
                <th>Status</th>
                <th>Action</th>
           </tr>  
          </thead>
          <tbody> 
           <?php  
           $i=1;  
           if (mysqli_num_rows($sql)>0) {  
                 while ($row=mysqli_fetch_assoc($sql)) { ?>  
                 <tr>  
                      <td><?php echo $i++ ?></td>  
                      <td><?php echo $row['Username'] ?></td>  
                      <td><?php echo $row['Position'] ?></td>
                      <td><?php echo $row['Recipe name'] ?></td>
                      <td><?php echo $row['Category'] ?></td>
                      <td><?php echo $row['Ingredients'] ?></td>
                      <td><?php echo $row['Instructions'] ?></td>
                      <td><?php echo $row['Status'] ?></td>    
                      
                           <?php  
                              if ($row['Status']==1) {  
                                echo "Approve";  
                              }if ($row['Status']==2) {  
                                echo "Disapprove";  
                              }
                           ?>  
                      
                      <td>
                        <form action="update_status.php" method="post">
                            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

                            <select name="status" onchange="this.form.submit()">
                                <option value="">Update Status</option>
                                <option value="Approved">Approve</option>
                                <option value="Disapproved">Disapprove</option>
                            </select>
                        </form>
                      </td>   
                 </tr>
                 <?php      }  
            } ?>   
          </tbody>           
      </table>  
 </div>  
 
 </body>  
 </html>  