<html>
    <head>
        @vite(['resources/js/appjava2.js'])
    </head>
    <body>
       <a href="/addsupplier">Add a Supplier</a>
       <form id="billForm">
            <label name="supp-name">Supplier</label>
            <select name="supp-name" id="supp-name">
            </select>     
            <label name="date">Date</label>
            <input type="date" name="date" id="date" />

            <label name="billno">Bill No.</label>
            <input type="text" name="billno" id="billno" />

            <label name="item">Items</label>
            <input type="text" name="item" id="item" />

            <label name="amt5">Amount 5%</label>
            <input type="number" name="amt5" id="amt5" min="0" value="0" class="gstinfields"/>

            <label name="amt12">Amount 12%</label>
            <input type="number" name="amt12" id="amt12" min=0 value="0" class="gstinfields"/>

            <label name="amt18">Amount 18%</label>
            <input type="number" name="amt18" id="amt18" min=0 value="0" class="gstinfields"/>

            <label name="amt28">Amount 28%</label>
            <input type="number" name="amt28" id="amt28" min=0 value="0" class="gstinfields"/>
            
            <input type="submit" />
        </form>
    </body>    
</html>    
