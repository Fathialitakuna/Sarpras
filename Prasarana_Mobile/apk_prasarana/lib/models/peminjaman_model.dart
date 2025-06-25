class PeminjamanModel {
  final int id;
  final String code;
  final String borrower_name;
  final int? barang_id;
  final int? jumlah;
  final String borrow_date;
  final String lokasi;
  final String return_date;
  final String barang;
 

  PeminjamanModel({
    required this.id, 
    required this.code, 
    required this.borrower_name, 
    required this.barang_id,
    required this.jumlah,
    required this.borrow_date,
    required this.lokasi,
    required this.return_date,
    required this.barang
  
  });

 factory PeminjamanModel.fromJson(Map<String, dynamic> json) {
  return PeminjamanModel(
    id: int.parse(json['id'].toString()),
    code: json['code'].toString(),
    borrower_name: json['borrower_name'].toString(),
    barang_id: int.parse(json['barang_id'].toString()),
    jumlah: int.parse(json['jumlah'].toString()),
    borrow_date: json['borrow_date'].toString(),
    lokasi: json['lokasi'].toString(),
    return_date: json['return_date'].toString(),
    barang: json['barang'].toString()
   
  );
 }
}