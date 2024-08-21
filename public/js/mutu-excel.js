document.getElementById('downloadExcel').addEventListener('click', function() {
    var wb = XLSX.utils.book_new();
    wb.Props = {
        Title: "Mutu Unit Data",
        Subject: "Mutu",
        Author: "Team IT KSH",
        CreatedDate: new Date()
    };
    wb.SheetNames.push("MutuUnit");

    var table = document.querySelector("table"); // Mendapatkan elemen tabel
    var ws_data = []; // Array untuk menampung data tabel

    // Ambil header tabel
    var header = [];
    table.querySelectorAll("thead th").forEach(th => {
        header.push(th.innerText);
    });
    ws_data.push(header);

    // Ambil data dari tubuh tabel
    table.querySelectorAll("tbody tr").forEach(tr => {
        var row = [];
        tr.querySelectorAll("td").forEach(td => {
            row.push(td.innerText);
        });
        ws_data.push(row);
    });

    var ws = XLSX.utils.aoa_to_sheet(ws_data); 
    wb.Sheets["MutuUnit"] = ws;

    var wbout = XLSX.write(wb, {bookType:'xlsx',  type: 'binary'});

    function s2ab(s) {
        var buf = new ArrayBuffer(s.length);
        var view = new Uint8Array(buf);
        for (var i=0; i<s.length; i++) view[i] = s.charCodeAt(i) & 0xFF;
        return buf;
    }

    saveAs(new Blob([s2ab(wbout)],{type:"application/octet-stream"}), 'mutu_unit.xlsx');
});
