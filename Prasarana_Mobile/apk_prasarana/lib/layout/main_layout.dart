
import 'package:flutter/material.dart';

import 'drawer.dart';

class MainLayout extends StatelessWidget {
  final String title;
  final Widget child;

  const MainLayout({super.key, required this.title, required this.child});
  @override
  Widget build(BuildContext context) {
    // TODO: implement build
    return Scaffold(
      appBar: AppBar(title: Text(title)),
      drawer: const DrawerMenu(),
      body: Column(
        children: [
       
          Expanded(child: child),
       
        ],
      ),
    );
  }
}