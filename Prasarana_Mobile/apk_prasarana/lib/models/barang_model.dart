class BarangModel {
  final int id;
  final String name;
  final int category_id;
  final String kategori;
  final int stock;

  BarangModel({
    required this.id, required this.name, required this.category_id, required this.stock, 
    required this.kategori
  });

 factory BarangModel.fromJson(Map<String, dynamic> json) {
  return BarangModel(
    id: int.parse(json['id'].toString()),
    name: json['name'].toString(),
    category_id: int.parse(json['category_id'].toString()),
    stock: int.parse(json['stock'].toString()),
    kategori: json['kategori'].toString(),
  );
 }
}