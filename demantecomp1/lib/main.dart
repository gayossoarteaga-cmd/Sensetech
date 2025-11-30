import 'package:flutter/material.dart';
import 'package:firebase_core/firebase_core.dart';
import 'package:firebase_app_check/firebase_app_check.dart';

import 'screens/home_screen.dart';
import 'screens/login_page.dart';
import 'screens/register_page.dart';
import 'screens/dashboard_page.dart';
import 'screens/splash_screen.dart';
import 'screens/admin_dashboard_page.dart';
import 'screens/curso_java_script_page.dart';
import 'screens/actividad_1_javascript_page.dart';
import 'screens/subir_actividad_page.dart';
import 'screens/acerca_de_page.dart';
import 'screens/mis_cursos_page.dart';
import 'screens/certificados_page.dart';
import 'screens/perfil_usuario_page.dart';

import 'theme/theme.dart';

void main() async {
  WidgetsFlutterBinding.ensureInitialized();
  await Firebase.initializeApp();

  // 🔒 Activar App Check en modo debug (sin necesidad de SHA)
  await FirebaseAppCheck.instance.activate(
    androidProvider: AndroidProvider.debug,
    appleProvider: AppleProvider.debug,
  );

  runApp(const DeManteCompApp());
}

class DeManteCompApp extends StatelessWidget {
  const DeManteCompApp({super.key});

  @override
  Widget build(BuildContext context) {
    return MaterialApp(
      title: 'DeManteComp',
      debugShowCheckedModeBanner: false,
      theme: AppTheme.lightTheme,
      home: const SplashScreen(),
      routes: {
        '/login': (context) => const LoginPage(),
        '/register': (context) => const RegisterPage(),
        '/dashboard': (context) => const DashboardPage(),
        '/admin': (context) => const AdminDashboardPage(),
        '/curso_javascript': (context) => const CursoJavaScriptPage(),
        '/actividad_js_1': (context) => const Actividad1JavaScriptPage(),
        '/subir_actividad': (context) => const SubirActividadPage(),
        '/acerca': (context) => const AcercaDePage(),
        '/mis_cursos': (context) => const MisCursosPage(),
        '/certificados': (context) => const CertificadosPage(),
        '/perfil': (context) => const PerfilUsuarioPage(),
      },
    );
  }
}

