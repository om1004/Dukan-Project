<html>
    <head>
        @vite(['resources/js/appjava2.js','resources/css/DukanHome.css'])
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
            <input type="number" class="amt" name="amt5" id="amt5" min="0" value="0" class="gstinfields"/>
            <p class="gst gst5">0</p>

            <label name="amt12">Amount 12%</label>
            <input type="number" class="amt" name="amt12" id="amt12" min=0 value="0" class="gstinfields"/>
            <p class="gst gst12">0</p>

            <label name="amt18">Amount 18%</label>
            <input type="number" class="amt" name="amt18" id="amt18" min=0 value="0" class="gstinfields"/>
            <p class="gst gst18">0</p>

            <label name="amt28">Amount 28%</label>
            <input type="number" class="amt" name="amt28" id="amt28" min=0 value="0" class="gstinfields"/>
            <p class="gst gst28">0</p>

            <h3>Total</h3>
            <h2 class="total">0</h2>

            <input type="submit" />
        </form>
    </body>    
</html>    
