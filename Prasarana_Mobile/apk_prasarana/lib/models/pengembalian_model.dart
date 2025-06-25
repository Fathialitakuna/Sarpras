

class PengembalianModel {
  final int id;
  final String code;
  final String peminjaman_id;
  final String tanggal_pengembalian;
  final String kondisi;
  final String code_peminjam;
  final String peminjam;
 

  PengembalianModel({
    required this.id, 
    required this.code, 
    required this.peminjaman_id, 
    required this.tanggal_pengembalian,
    required this.kondisi,
    required this.code_peminjam,
    required this.peminjam
    
  
  });

 factory PengembalianModel.fromJson(Map<String, dynamic> json) {
  return PengembalianModel(
    id: int.parse(json['id'].toString()),
    code: json['code'].toString(),
    peminjaman_id: json['peminjaman_id'].toString(),
    tanggal_pengembalian: json['tanggal_pengembalian'].toString(),
    kondisi: json['kondisi'].toString(),
    code_peminjam: json['code_peminjam'].toString(),
    peminjam: json['peminjam'].toString(),
  );
 }
}
