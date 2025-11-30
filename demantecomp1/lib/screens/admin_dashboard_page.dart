import 'package:flutter/material.dart';
import 'package:cloud_firestore/cloud_firestore.dart';
import 'package:flutter_tts/flutter_tts.dart';

class AdminDashboardPage extends StatefulWidget {
  const AdminDashboardPage({super.key});

  @override
  State<AdminDashboardPage> createState() => _AdminDashboardPageState();
}

class _AdminDashboardPageState extends State<AdminDashboardPage>
    with SingleTickerProviderStateMixin {
  final TextEditingController _nombreController = TextEditingController();
  final TextEditingController _correoController = TextEditingController();
  final TextEditingController _cursoNombreController = TextEditingController();
  late TabController _tabController;

  final FlutterTts flutterTts = FlutterTts();
  bool _isHighContrast = false;
  bool _isTtsEnabled = false;
  double _textScale = 1.0;

  @override
  void initState() {
    _tabController = TabController(length: 3, vsync: this);
    _tabController.addListener(_handleTabChange);
    super.initState();
  }

  void _handleTabChange() {
    if (_tabController.indexIsChanging) return;
    if (_isTtsEnabled) {
      String tabName = '';
      switch (_tabController.index) {
        case 0:
          tabName = 'Usuarios';
          break;
        case 1:
          tabName = 'Cursos';
          break;
        case 2:
          tabName = 'Calificaciones';
          break;
      }
      _speak('Apartado $tabName seleccionado');
    }
  }

  Future<void> _speak(String text) async {
    await flutterTts.setLanguage('es-MX');
    await flutterTts.setPitch(1.0);
    await flutterTts.speak(text);
  }

  Future<bool> _mostrarConfirmacion(String mensaje) async {
    return await showDialog<bool>(
          context: context,
          builder: (context) => AlertDialog(
            title: const Text('Confirmación'),
            content: Text(mensaje),
            actions: [
              TextButton(
                onPressed: () => Navigator.of(context).pop(false),
                child: const Text('Cancelar'),
              ),
              ElevatedButton(
                onPressed: () => Navigator.of(context).pop(true),
                child: const Text('Confirmar'),
              ),
            ],
          ),
        ) ??
        false;
  }

  void _mostrarDialogoEditarUsuario({
    required String uid,
    required String nombreActual,
    required String correoActual,
  }) {
    _nombreController.text = nombreActual;
    _correoController.text = correoActual;

    showDialog(
      context: context,
      builder: (context) => AlertDialog(
        title: const Text('Editar usuario'),
        content: Column(
          mainAxisSize: MainAxisSize.min,
          children: [
            TextField(
              controller: _nombreController,
              decoration: const InputDecoration(labelText: 'Nuevo nombre'),
            ),
            TextField(
              controller: _correoController,
              decoration: const InputDecoration(labelText: 'Nuevo correo'),
            ),
          ],
        ),
        actions: [
          TextButton(
            onPressed: () => Navigator.of(context).pop(),
            child: const Text('Cancelar'),
          ),
          ElevatedButton(
            onPressed: () async {
              final confirm =
                  await _mostrarConfirmacion('Guardar los cambios del usuario?');
              if (!confirm) return;
              await FirebaseFirestore.instance
                  .collection('usuarios')
                  .doc(uid)
                  .update({
                'nombre': _nombreController.text.trim(),
                'correo': _correoController.text.trim(),
              });
              Navigator.of(context).pop();
            },
            child: const Text('Guardar'),
          ),
        ],
      ),
    );
  }

  void _mostrarDialogoEditarCurso({
    required String cursoId,
    required String nombreActual,
  }) {
    _cursoNombreController.text = nombreActual;
    showDialog(
      context: context,
      builder: (context) => AlertDialog(
        title: const Text('Editar curso'),
        content: TextField(
          controller: _cursoNombreController,
          decoration: const InputDecoration(labelText: 'Nuevo nombre del curso'),
        ),
        actions: [
          TextButton(
            onPressed: () => Navigator.of(context).pop(),
            child: const Text('Cancelar'),
          ),
          ElevatedButton(
            onPressed: () async {
              final confirm =
                  await _mostrarConfirmacion('Guardar los cambios del curso?');
              if (!confirm) return;
              await FirebaseFirestore.instance
                  .collection('cursos')
                  .doc(cursoId)
                  .update({
                'nombre': _cursoNombreController.text.trim(),
              });
              Navigator.of(context).pop();
            },
            child: const Text('Guardar'),
          ),
        ],
      ),
    );
  }

  void _confirmarEliminacion(String uid, String nombre, String tipo) async {
    final confirmar =
        await _mostrarConfirmacion('Eliminar $tipo "$nombre" permanentemente?');
    if (!confirmar) return;

    await FirebaseFirestore.instance.collection(tipo).doc(uid).delete();
    ScaffoldMessenger.of(context).showSnackBar(
      SnackBar(content: Text('$tipo eliminado exitosamente')),
    );
  }

  void _mostrarDialogoNuevoCurso() {
    _cursoNombreController.clear();
    showDialog(
      context: context,
      builder: (context) => AlertDialog(
        title: const Text('Agregar nuevo curso'),
        content: TextField(
          controller: _cursoNombreController,
          decoration: const InputDecoration(labelText: 'Nombre del curso'),
        ),
        actions: [
          TextButton(
            onPressed: () => Navigator.of(context).pop(),
            child: const Text('Cancelar'),
          ),
          ElevatedButton(
            onPressed: () async {
              await FirebaseFirestore.instance.collection('cursos').add({
                'nombre': _cursoNombreController.text.trim(),
              });
              Navigator.of(context).pop();
            },
            child: const Text('Agregar'),
          ),
        ],
      ),
    );
  }

  void _mostrarDialogoEvaluacion(String inscripcionId, String calif, String retro, bool certificadoActual) {
    final TextEditingController _califController = TextEditingController(text: calif);
    final TextEditingController _retroController = TextEditingController(text: retro);
    bool _certificado = certificadoActual;

    showDialog(
      context: context,
      builder: (context) => AlertDialog(
        title: const Text('Evaluar Inscripción'),
        content: StatefulBuilder(
          builder: (context, setState) => Column(
            mainAxisSize: MainAxisSize.min,
            children: [
              TextField(
                controller: _califController,
                keyboardType: TextInputType.number,
                decoration: const InputDecoration(labelText: 'Calificación'),
              ),
              TextField(
                controller: _retroController,
                decoration: const InputDecoration(labelText: 'Retroalimentación'),
              ),
              Row(
                children: [
                  const Text('Certificado: '),
                  Checkbox(
                    value: _certificado,
                    onChanged: (value) {
                      setState(() => _certificado = value!);
                    },
                  ),
                ],
              ),
            ],
          ),
        ),
        actions: [
          TextButton(
            onPressed: () => Navigator.pop(context),
            child: const Text('Cancelar'),
          ),
          ElevatedButton(
            onPressed: () async {
              final califNum = double.tryParse(_califController.text.trim()) ?? 0;
              await FirebaseFirestore.instance.collection('inscripciones').doc(inscripcionId).update({
                'calificacion': califNum,
                'retroalimentacion': _retroController.text.trim(),
                'certificadoOtorgado': _certificado,
                'fechaCertificado': _certificado ? DateTime.now().toString().split(' ')[0] : null,
              });
              Navigator.pop(context);
            },
            child: const Text('Guardar'),
          ),
        ],
      ),
    );
  }

  Widget _usuariosTab() {
    return StreamBuilder<QuerySnapshot>(
      stream: FirebaseFirestore.instance.collection('usuarios').snapshots(),
      builder: (context, snapshot) {
        if (!snapshot.hasData) return const Center(child: CircularProgressIndicator());
        final usuarios = snapshot.data!.docs;
        return ListView.builder(
          itemCount: usuarios.length,
          padding: const EdgeInsets.all(8),
          itemBuilder: (context, index) {
            final doc = usuarios[index];
            final data = doc.data() as Map<String, dynamic>;
            final cardText = 'Usuario: ${data['nombre'] ?? ''}, Correo: ${data['correo'] ?? ''}';
            return InkWell(
              onTap: () {
                if (_isTtsEnabled) {
                  _speak(cardText);
                }
              },
              child: Card(
                color: _isHighContrast ? Colors.white : Colors.white,
                child: ListTile(
                  title: Text(data['nombre'] ?? ''),
                  subtitle: Text(data['correo'] ?? ''),
                  trailing: Wrap(
                    children: [
                      IconButton(
                        icon: const Icon(Icons.edit),
                        onPressed: () => _mostrarDialogoEditarUsuario(
                          uid: doc.id,
                          nombreActual: data['nombre'],
                          correoActual: data['correo'],
                        ),
                      ),
                      IconButton(
                        icon: const Icon(Icons.delete),
                        onPressed: () => _confirmarEliminacion(doc.id, data['nombre'], 'usuarios'),
                      ),
                    ],
                  ),
                ),
              ),
            );
          },
        );
      },
    );
  }

  Widget _cursosTab() {
    return Column(
      children: [
        Padding(
          padding: const EdgeInsets.all(12.0),
          child: ElevatedButton.icon(
            onPressed: _mostrarDialogoNuevoCurso,
            icon: const Icon(Icons.add),
            label: const Text('Agregar Curso'),
          ),
        ),
        Expanded(
          child: StreamBuilder<QuerySnapshot>(
            stream: FirebaseFirestore.instance.collection('cursos').snapshots(),
            builder: (context, snapshot) {
              if (!snapshot.hasData) return const Center(child: CircularProgressIndicator());
              final cursos = snapshot.data!.docs;
              return ListView.builder(
                itemCount: cursos.length,
                itemBuilder: (context, index) {
                  final curso = cursos[index];
                  final nombre = (curso.data() as Map<String, dynamic>)['nombre'];
                  return InkWell(
                    onTap: () {
                      if (_isTtsEnabled) {
                        _speak('Curso: $nombre');
                      }
                    },
                    child: Card(
                      color: _isHighContrast ? Colors.white : Colors.white,
                      child: ListTile(
                        title: Text(nombre),
                        trailing: Wrap(
                          children: [
                            IconButton(
                              icon: const Icon(Icons.edit),
                              onPressed: () => _mostrarDialogoEditarCurso(
                                cursoId: curso.id,
                                nombreActual: nombre,
                              ),
                            ),
                            IconButton(
                              icon: const Icon(Icons.delete),
                              onPressed: () => _confirmarEliminacion(curso.id, nombre, 'cursos'),
                            ),
                          ],
                        ),
                      ),
                    ),
                  );
                },
              );
            },
          ),
        ),
      ],
    );
  }

  Widget _tabCalificaciones() {
    return StreamBuilder<QuerySnapshot>(
      stream: FirebaseFirestore.instance.collection('inscripciones').snapshots(),
      builder: (context, snapshot) {
        if (!snapshot.hasData) return const Center(child: CircularProgressIndicator());
        final inscripciones = snapshot.data!.docs;

        return ListView.builder(
          itemCount: inscripciones.length,
          itemBuilder: (context, index) {
            final doc = inscripciones[index];
            final data = doc.data() as Map<String, dynamic>;

            final uid = data['uid'];
            final nombreCurso = data['nombreCurso'] ?? 'Curso';
            final calificacion = data['calificacion']?.toString() ?? '';
            final retro = data['retroalimentacion'] ?? '';
            final certificado = data['certificadoOtorgado'] ?? false;

            return FutureBuilder<DocumentSnapshot>(
              future: FirebaseFirestore.instance.collection('usuarios').doc(uid).get(),
              builder: (context, userSnapshot) {
                String nombreUsuario = 'Desconocido';
                if (userSnapshot.hasData && userSnapshot.data!.exists) {
                  final userData = userSnapshot.data!.data() as Map<String, dynamic>;
                  nombreUsuario = userData['nombre'] ?? 'Sin nombre';
                }
                final cardText = 'Curso: $nombreCurso, Estudiante: $nombreUsuario, Calificación: $calificacion, Retroalimentación: $retro, Certificado: ${certificado ? 'Otorgado' : 'Pendiente'}';

                return InkWell(
                  onTap: () {
                    if (_isTtsEnabled) {
                      _speak(cardText);
                    }
                  },
                  child: Card(
                    margin: const EdgeInsets.all(8),
                    color: _isHighContrast ? Colors.white : Colors.white,
                    child: ListTile(
                      title: Text('$nombreCurso'),
                      subtitle: Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          Text('Estudiante: $nombreUsuario'),
                          Text('Calificación: $calificacion'),
                          Text('Retroalimentación: $retro'),
                          Text('Certificado: ${certificado ? 'Otorgado' : 'Pendiente'}'),
                        ],
                      ),
                      trailing: Wrap(
                        spacing: 8,
                        children: [
                          IconButton(
                            icon: const Icon(Icons.edit),
                            onPressed: () => _mostrarDialogoEvaluacion(
                              doc.id,
                              calificacion,
                              retro,
                              certificado,
                            ),
                          ),
                          IconButton(
                            icon: const Icon(Icons.delete, color: Colors.red),
                            onPressed: () async {
                              final confirmar = await _mostrarConfirmacion(
                                '¿Eliminar inscripción de "$nombreUsuario" al curso "$nombreCurso"?',
                              );
                              if (confirmar) {
                                await FirebaseFirestore.instance.collection('inscripciones').doc(doc.id).delete();
                                ScaffoldMessenger.of(context).showSnackBar(
                                  const SnackBar(content: Text('Inscripción eliminada')),
                                );
                              }
                            },
                          ),
                        ],
                      ),
                    ),
                  ),
                );
              },
            );
          },
        );
      },
    );
  }

  @override
  Widget build(BuildContext context) {
    final bgColor = _isHighContrast ? Colors.black : Colors.white;

    return MediaQuery(
      data: MediaQuery.of(context).copyWith(textScaleFactor: _textScale),
      child: Scaffold(
        backgroundColor: bgColor,
        appBar: AppBar(
          backgroundColor: const Color(0xFF751D65),
          leading: Builder(
            builder: (context) => IconButton(
              icon: const Icon(Icons.menu),
              onPressed: () {
                Scaffold.of(context).openDrawer();
              },
            ),
          ),
          title: const Text('Panel del Administrador'),
          bottom: TabBar(
            controller: _tabController,
            tabs: const [
              Tab(icon: Icon(Icons.people), text: 'Usuarios'),
              Tab(icon: Icon(Icons.book), text: 'Cursos'),
              Tab(icon: Icon(Icons.check_circle_outline), text: 'Calificaciones'),
            ],
          ),
        ),
        drawer: Drawer(
          child: ListView(
            padding: EdgeInsets.zero,
            children: [
              const DrawerHeader(
                decoration: BoxDecoration(color: Color(0xFF751D65)),
                child: Text(
                  'Accesibilidad Digital',
                  style: TextStyle(color: Colors.white, fontSize: 20),
                ),
              ),
              SwitchListTile(
                title: const Text('Alto Contraste'),
                value: _isHighContrast,
                onChanged: (value) {
                  setState(() {
                    _isHighContrast = value;
                  });
                  if (_isTtsEnabled) {
                    _speak(value ? 'Alto contraste activado' : 'Alto contraste desactivado');
                  }
                },
              ),
              SwitchListTile(
                title: const Text('Lectura en Voz Alta'),
                value: _isTtsEnabled,
                onChanged: (value) {
                  setState(() {
                    _isTtsEnabled = value;
                  });
                  if (_isTtsEnabled) {
                    _speak('Lectura en voz alta activada');
                  } else {
                    _speak('Lectura en voz alta desactivada');
                  }
                },
              ),
              ListTile(
                leading: const Icon(Icons.zoom_in),
                title: const Text('Aumentar Texto'),
                onTap: () {
                  setState(() {
                    if (_textScale < 2.0) _textScale += 0.1;
                  });
                  if (_isTtsEnabled) {
                    _speak('Aumento de texto activado');
                  }
                },
              ),
              ListTile(
                leading: const Icon(Icons.zoom_out),
                title: const Text('Reducir Texto'),
                onTap: () {
                  setState(() {
                    if (_textScale > 0.8) _textScale -= 0.1;
                  });
                  if (_isTtsEnabled) {
                    _speak('Reducción de texto activada');
                  }
                },
              ),
            ],
          ),
        ),
        body: TabBarView(
          controller: _tabController,
          children: [
            _usuariosTab(),
            _cursosTab(),
            _tabCalificaciones(),
          ],
        ),
      ),
    );
  }
}
