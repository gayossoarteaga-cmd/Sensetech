import 'dart:io';
import 'package:firebase_auth/firebase_auth.dart';
import 'package:flutter/material.dart';
import 'package:firebase_storage/firebase_storage.dart';
import 'package:file_picker/file_picker.dart';
import 'package:cloud_firestore/cloud_firestore.dart';

class SubirActividadPage extends StatefulWidget {
  const SubirActividadPage({super.key});

  @override
  State<SubirActividadPage> createState() => _SubirActividadPageState();
}

class _SubirActividadPageState extends State<SubirActividadPage> {
  File? _archivoSeleccionado;
  bool _subiendo = false;

  Future<void> _seleccionarArchivo() async {
    final resultado = await FilePicker.platform.pickFiles();
    if (resultado != null && resultado.files.single.path != null) {
      setState(() {
        _archivoSeleccionado = File(resultado.files.single.path!);
      });
    }
  }

  Future<void> _subirActividad() async {
    if (_archivoSeleccionado == null) return;

    setState(() => _subiendo = true);

    final user = FirebaseAuth.instance.currentUser;
    final nombreArchivo = 'actividades/${user!.uid}_${DateTime.now().millisecondsSinceEpoch}';

    try {
      final ref = FirebaseStorage.instance.ref().child(nombreArchivo);
      final uploadTask = await ref.putFile(_archivoSeleccionado!);
      final url = await uploadTask.ref.getDownloadURL();

      await FirebaseFirestore.instance.collection('entregas').add({
        'uid': user.uid,
        'nombre': user.email,
        'archivoUrl': url,
        'fecha': Timestamp.now(),
        'estado': 'pendiente',
      });

      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(content: Text('Actividad subida con éxito')),
      );
      setState(() {
        _archivoSeleccionado = null;
        _subiendo = false;
      });
    } catch (e) {
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(content: Text('Error al subir: $e')),
      );
      setState(() => _subiendo = false);
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text('Subir Actividad')),
      body: Padding(
        padding: const EdgeInsets.all(20),
        child: Column(
          children: [
            ElevatedButton.icon(
              onPressed: _seleccionarArchivo,
              icon: const Icon(Icons.upload_file),
              label: const Text('Seleccionar archivo'),
            ),
            const SizedBox(height: 10),
            if (_archivoSeleccionado != null)
              Text('Archivo: ${_archivoSeleccionado!.path.split('/').last}'),
            const SizedBox(height: 20),
            _subiendo
                ? const CircularProgressIndicator()
                : ElevatedButton.icon(
                    onPressed: _subirActividad,
                    icon: const Icon(Icons.cloud_upload),
                    label: const Text('Subir actividad'),
                  ),
          ],
        ),
      ),
    );
  }
}
