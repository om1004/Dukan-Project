<html>
    <head>
        @vite(['resources/js/appjava.js','resources/css/DukanHome.css'])
    </head>
    <body>
        <a href="/addbill">Add Bills</a>
        <form id="supplierForm">
            <label name="supp-name">Supplier Name</label>
            <input type="text" name="supp-name" id="supp-name" /> 
            <label name="supp-gstin">Supplier GSTIN</label>
            <input type="text" name="supp-gstin" id="supp-gstin" /> 
            <input type="submit" />
        </form>
        <table id="suppliers" style="border: 2px solid red;">
            <thead>
                <tr>
                    <td>Id</td>
                    <td>Supplier</td>
                    <td>GSTIN</td>
                </tr>    
            </thead>    
            <tbody>
            </tbody>    
        </table>        
    </body>    
</html>    
