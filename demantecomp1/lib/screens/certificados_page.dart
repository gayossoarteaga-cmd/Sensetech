import 'package:flutter/material.dart';
import 'package:cloud_firestore/cloud_firestore.dart';
import 'package:firebase_auth/firebase_auth.dart';
import 'package:intl/intl.dart';

class CertificadosPage extends StatelessWidget {
  const CertificadosPage({super.key});

  @override
  Widget build(BuildContext context) {
    final userId = FirebaseAuth.instance.currentUser?.uid;

    return Scaffold(
      appBar: AppBar(
        title: const Text('Mis Certificados'),
         backgroundColor: const Color(0xFF751D65),
      ),
      body: userId == null
          ? const Center(child: Text('No has iniciado sesión.'))
          : StreamBuilder<QuerySnapshot>(
              stream: FirebaseFirestore.instance
                  .collection('inscripciones')
                  .where('usuarioId', isEqualTo: userId)
                  .where('certificadoOtorgado', isEqualTo: true)
                  .snapshots(),
              builder: (context, snapshot) {
                if (snapshot.connectionState == ConnectionState.waiting) {
                  return const Center(child: CircularProgressIndicator());
                }

                if (!snapshot.hasData || snapshot.data!.docs.isEmpty) {
                  return const Center(child: Text('Aún no tienes certificados disponibles.'));
                }

                final certificados = snapshot.data!.docs;

                return ListView.builder(
                  padding: const EdgeInsets.all(16.0),
                  itemCount: certificados.length,
                  itemBuilder: (context, index) {
                    final data = certificados[index].data() as Map<String, dynamic>;
                    final curso = data['curso'] ?? 'Curso desconocido';
                    final fechaRaw = data['fechaCertificado'];
                    String fecha = 'Fecha desconocida';

                    if (fechaRaw != null && fechaRaw is Timestamp) {
                      final date = fechaRaw.toDate();
                      fecha = DateFormat('dd/MM/yyyy').format(date);
                    }

                    return Card(
                      margin: const EdgeInsets.symmetric(vertical: 8),
                      child: ListTile(
                        leading: const Icon(Icons.school, color: Colors.green),
                        title: Text(curso),
                        subtitle: Text('Certificado obtenido el $fecha'),
                        trailing: const Icon(Icons.download),
                        onTap: () {
                          // Aquí puedes agregar lógica para ver o descargar el certificado en el futuro
                        },
                      ),
                    );
                  },
                );
              },
            ),
    );
  }
}

