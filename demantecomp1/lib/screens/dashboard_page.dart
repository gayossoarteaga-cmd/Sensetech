import 'package:cloud_firestore/cloud_firestore.dart';
import 'package:firebase_auth/firebase_auth.dart';
import 'package:flutter/material.dart';
import 'package:flutter_tts/flutter_tts.dart';

class DashboardPage extends StatefulWidget {
  const DashboardPage({super.key});

  @override
  State<DashboardPage> createState() => _DashboardPageState();
}

class _DashboardPageState extends State<DashboardPage> with SingleTickerProviderStateMixin {
  String nombreUsuario = 'Usuario';

  final FlutterTts flutterTts = FlutterTts();
  bool _isHighContrast = false;
  bool _isTtsEnabled = false;
  double _textScale = 1.0;

  late TabController _tabController;

  @override
  void initState() {
    super.initState();
    _cargarNombreUsuario();
    _tabController = TabController(length: 5, vsync: this);
    _tabController.addListener(_handleTabChange);
  }

  @override
  void dispose() {
    _tabController.dispose();
    super.dispose();
  }

  Future<void> _cargarNombreUsuario() async {
    final uid = FirebaseAuth.instance.currentUser?.uid;
    if (uid != null) {
      final doc = await FirebaseFirestore.instance.collection('usuarios').doc(uid).get();
      final data = doc.data();
      if (data != null && data['nombre'] != null) {
        setState(() {
          nombreUsuario = data['nombre'];
        });
      }
    }
  }

  void _handleTabChange() {
    if (_isTtsEnabled && _tabController.indexIsChanging == false) {
      String mensaje = '';
      switch (_tabController.index) {
        case 0:
          mensaje = 'Sección Cursos';
          break;
        case 1:
          mensaje = 'Sección Progreso';
          break;
        case 2:
          mensaje = 'Sección Certificados';
          break;
        case 3:
          mensaje = 'Sección Perfil';
          break;
        case 4:
          mensaje = 'Sección Acerca de nosotros';
          break;
      }
      _speak(mensaje);
    }
  }

  Future<void> _speak(String text) async {
    await flutterTts.setLanguage('es-MX');
    await flutterTts.setPitch(1.0);
    await flutterTts.speak(text);
  }

  Future<void> _inscribirseYRedirigir(
    BuildContext context, {
    required String idCurso,
    required String tituloCurso,
    required String descripcion,
    required String ruta,
  }) async {
    final usuario = FirebaseAuth.instance.currentUser;
    if (usuario == null) return;

    if (_isTtsEnabled) {
      _speak('Curso: $tituloCurso. Descripción: $descripcion');
    }

    final inscripcionRef = FirebaseFirestore.instance
        .collection('inscripciones')
        .doc('${usuario.uid}_$idCurso');

    final existe = await inscripcionRef.get();
    if (!existe.exists) {
      await inscripcionRef.set({
        'uid': usuario.uid,
        'cursoId': idCurso,
        'nombreCurso': tituloCurso,
        'progreso': 0.0,
        'certificadoOtorgado': false,
        'retroalimentacion': '',
        'fechaInscripcion': Timestamp.now(),
      });
    }

    Navigator.pushNamed(context, ruta);
  }

  @override
  Widget build(BuildContext context) {
    final bgColor = _isHighContrast ? Colors.black : Colors.white;
    final textColor = _isHighContrast ? Colors.white : Colors.black;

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
                if (_isTtsEnabled) {
                  _speak('Menú abierto');
                }
                Scaffold.of(context).openDrawer();
              },
            ),
          ),
          title: Column(
            crossAxisAlignment: CrossAxisAlignment.center,
            children: [
              Text('Bienvenido',
                  style: TextStyle(fontSize: 14, color: Colors.white)), // Texto blanco
              Text(nombreUsuario,
                  style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold, color: Colors.white)), // Texto blanco
            ],
          ),
          actions: [
            Padding(
              padding: const EdgeInsets.only(right: 16.0),
              child: CircleAvatar(
                radius: 18,
                backgroundImage: AssetImage('lib/assets/cicacep.jpeg'),
              ),
            ),
          ],
          bottom: TabBar(
            controller: _tabController,
            labelColor: Colors.white,
            unselectedLabelColor: Colors.white70,
            tabs: const [
              Tab(text: 'Cursos'),
              Tab(text: 'Progreso'),
              Tab(text: 'Certificados'),
              Tab(text: 'Perfil'),
              Tab(text: 'Acerca de'),
            ],
          ),
        ),
        drawer: Drawer(
          child: ListView(
            padding: EdgeInsets.zero,
            children: [
              const DrawerHeader(
                decoration: BoxDecoration(
                  color: Color(0xFF751D65),
                ),
                child: Text(
                  'Accesibilidad Digital',
                  style: TextStyle(color: Colors.white, fontSize: 20),
                ),
              ),
              SwitchListTile(
                title: const Text('Alto Contraste'),
                value: _isHighContrast,
                onChanged: (bool value) {
                  setState(() {
                    _isHighContrast = value;
                    if (_isTtsEnabled) {
                      _speak(value ? 'Alto contraste activado' : 'Alto contraste desactivado');
                    }
                  });
                },
              ),
              SwitchListTile(
                title: const Text('Lectura en Voz Alta'),
                value: _isTtsEnabled,
                onChanged: (bool value) {
                  setState(() {
                    _isTtsEnabled = value;
                    if (value) {
                      _speak('Lectura de voz activada');
                    }
                  });
                },
              ),
              ListTile(
                leading: const Icon(Icons.zoom_in),
                title: const Text('Aumentar Texto'),
                onTap: () {
                  setState(() {
                    if (_textScale < 2.0) _textScale += 0.1;
                    if (_isTtsEnabled) {
                      _speak('Tamaño de texto aumentado');
                    }
                  });
                },
              ),
              ListTile(
                leading: const Icon(Icons.zoom_out),
                title: const Text('Reducir Texto'),
                onTap: () {
                  setState(() {
                    if (_textScale > 0.8) _textScale -= 0.1;
                    if (_isTtsEnabled) {
                      _speak('Tamaño de texto reducido');
                    }
                  });
                },
              ),
            ],
          ),
        ),
        body: TabBarView(
          controller: _tabController,
          children: [
            // TAB 1: CURSOS
            Padding(
              padding: const EdgeInsets.all(16.0),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.center,
                children: [
                  Text(
                    'Aprende desde cero con nuestros cursos en línea',
                    textAlign: TextAlign.center,
                    style: TextStyle(
                        fontSize: 20,
                        fontWeight: FontWeight.bold,
                        color: textColor),
                  ),
                  const SizedBox(height: 5),
                  Text(
                    'Aprende y certifícate!!!',
                    style: TextStyle(fontSize: 16, color: textColor),
                  ),
                  const SizedBox(height: 20),
                  Expanded(
                    child: ListView(
                      scrollDirection: Axis.horizontal,
                      children: [
                        _buildCursoCard(
                          context,
                          idCurso: 'javascript',
                          titulo: 'Curso de JavaScript',
                          descripcion: 'Aprende lo básico de la programación en JS',
                          icono: Icons.language,
                          ruta: '/curso_javascript',
                        ),
                        _buildCursoCard(
                          context,
                          idCurso: 'html',
                          titulo: 'Curso de HTML',
                          descripcion: 'PROXIMAMENTE',
                          icono: Icons.web,
                          ruta: '/curso_html',
                        ),
                        _buildCursoCard(
                          context,
                          idCurso: 'python',
                          titulo: 'Curso de Python',
                          descripcion: 'PROXIMAMENTE',
                          icono: Icons.code,
                          ruta: '/curso_python',
                        ),
                      ],
                    ),
                  ),
                ],
              ),
            ),

            // TAB 2: PROGRESO
            Center(
              child: ElevatedButton(
                onPressed: () {
                  if (_isTtsEnabled) {
                    _speak('Ver mis cursos');
                  }
                  Navigator.pushNamed(context, '/mis_cursos');
                },
                child: const Text('Ver mis cursos'),
              ),
            ),

            // TAB 3: CERTIFICADOS
            Center(
              child: ElevatedButton(
                onPressed: () {
                  if (_isTtsEnabled) {
                    _speak('Ver certificados');
                  }
                  Navigator.pushNamed(context, '/certificados');
                },
                child: const Text('Ver certificados'),
              ),
            ),

            // TAB 4: PERFIL
            Center(
              child: ElevatedButton(
                onPressed: () {
                  if (_isTtsEnabled) {
                    _speak('Mi perfil');
                  }
                  Navigator.pushNamed(context, '/perfil');
                },
                child: const Text('Mi perfil'),
              ),
            ),

            // TAB 5: ACERCA DE
            Center(
              child: ElevatedButton(
                onPressed: () {
                  if (_isTtsEnabled) {
                    _speak('Acerca de nosotros');
                  }
                  Navigator.pushNamed(context, '/acerca');
                },
                child: const Text('Acerca de nosotros'),
              ),
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildCursoCard(
    BuildContext context, {
    required String idCurso,
    required String titulo,
    required String descripcion,
    required IconData icono,
    required String ruta,
  }) {
    return Card(
      elevation: 4,
      margin: const EdgeInsets.symmetric(horizontal: 8.0),
      child: Container(
        width: 220,
        padding: const EdgeInsets.all(16),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Icon(icono, size: 36, color: Colors.green[800]),
            const SizedBox(height: 8),
            Text(titulo, style: const TextStyle(fontSize: 16, fontWeight: FontWeight.bold)),
            const SizedBox(height: 6),
            Text(descripcion, style: const TextStyle(fontSize: 13)),
            const Spacer(),
            Center(
              child: ElevatedButton(
                onPressed: () {
                  showDialog(
                    context: context,
                    builder: (context) => AlertDialog(
                      title: const Text('¿Deseas suscribirte a este curso?'),
                      actions: [
                        TextButton(
                          child: const Text('Cancelar'),
                          onPressed: () => Navigator.pop(context),
                        ),
                        ElevatedButton(
                          child: const Text('Sí'),
                          onPressed: () async {
                            Navigator.pop(context);
                            await _inscribirseYRedirigir(
                              context,
                              idCurso: idCurso,
                              tituloCurso: titulo,
                              descripcion: descripcion,
                              ruta: ruta,
                            );
                          },
                        ),
                      ],
                    ),
                  );
                },
                child: const Text('IR'),
              ),
            )
          ],
        ),
      ),
    );
  }
}