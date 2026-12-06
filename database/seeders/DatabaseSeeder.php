<?php

namespace Database\Seeders;

use App\Models\Empresa;
use App\Models\EvaluacionExperta;
use App\Models\Oferta;
use App\Models\Perfil;
use App\Models\Postulacion;
use App\Models\Rol;
use App\Models\Usuario;
use Illuminate\Database\Seeder;

// DATOS SINTETICOS de demostracion y evaluacion (no son personas reales).
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Administrador', 'Reclutador', 'Postulante'] as $r) {
            Rol::create(['nombre_rol' => $r]);
        }

        $tech = Empresa::create(['razon_social' => 'TechSolutions Perú S.A.C.', 'ruc' => '20601234567',
            'sector' => 'Tecnología y Desarrollo de Software', 'descripcion' => 'Consultora de soluciones web distribuidas y cloud.']);
        $innova = Empresa::create(['razon_social' => 'InnovaFinanzas Corp S.A.', 'ruc' => '20559876543',
            'sector' => 'Finanzas y Banca Digital', 'descripcion' => 'Entidad financiera enfocada en transformación digital.']);

        Usuario::create(['id_rol' => Rol::ADMINISTRADOR, 'nombres' => 'Admin', 'apellidos' => 'TalentMatch',
            'correo' => 'admin@talentmatch.test', 'contrasena' => 'Demo2026!']);
        $rec1 = Usuario::create(['id_rol' => Rol::RECLUTADOR, 'id_empresa' => $tech->id_empresa, 'nombres' => 'Carlos Alberto',
            'apellidos' => 'Mendoza Ríos', 'correo' => 'reclutador@techsolutions.test', 'contrasena' => 'Demo2026!']);
        $rec2 = Usuario::create(['id_rol' => Rol::RECLUTADOR, 'id_empresa' => $innova->id_empresa, 'nombres' => 'Rosa',
            'apellidos' => 'Quispe Lara', 'correo' => 'reclutador@innovafinanzas.test', 'contrasena' => 'Demo2026!']);

        // ---------- ofertas ----------
        $o = [];
        $o[1] = Oferta::create(['id_empresa' => $tech->id_empresa, 'id_reclutador' => $rec1->id_usuario,
            'titulo' => 'Desarrollador Backend PHP/Laravel', 'area_departamento' => 'Ingeniería de Software',
            'descripcion' => 'Construir y mantener aplicaciones web cliente-servidor bajo el patrón MVC e integrar servicios externos.',
            'requisitos_tecnicos' => 'PHP, Laravel, MySQL, APIs REST, Git, Eloquent ORM', 'modalidad' => 'Híbrido']);
        $o[2] = Oferta::create(['id_empresa' => $tech->id_empresa, 'id_reclutador' => $rec1->id_usuario,
            'titulo' => 'Desarrollador Frontend React', 'area_departamento' => 'Ingeniería de Software',
            'descripcion' => 'Desarrollar interfaces web responsivas y conectarlas con los servicios del backend.',
            'requisitos_tecnicos' => 'JavaScript, React, HTML5, CSS3, consumo de APIs REST, Git', 'modalidad' => 'Remoto']);
        $o[3] = Oferta::create(['id_empresa' => $innova->id_empresa, 'id_reclutador' => $rec2->id_usuario,
            'titulo' => 'Analista de Datos', 'area_departamento' => 'Inteligencia de Negocios',
            'descripcion' => 'Preparar, analizar y visualizar datos de clientes y productos financieros para apoyar decisiones.',
            'requisitos_tecnicos' => 'SQL, Python, Power BI, estadística, limpieza de datos, Excel avanzado', 'modalidad' => 'Presencial']);
        $o[4] = Oferta::create(['id_empresa' => $innova->id_empresa, 'id_reclutador' => $rec2->id_usuario,
            'titulo' => 'Ingeniero DevOps Cloud', 'area_departamento' => 'Infraestructura',
            'descripcion' => 'Automatizar despliegues y mantener la plataforma digital del banco disponible y monitoreada.',
            'requisitos_tecnicos' => 'Docker, Linux, CI/CD, AWS, Git, monitoreo de servicios', 'modalidad' => 'Híbrido']);

        // ---------- postulantes (sinteticos) ----------
        // [nombres, apellidos, titular, habilidades, experiencia [puesto, descripcion, inicio, fin], relevancia por oferta [o1,o2,o3,o4]]
        $postulantes = [
            ['Luis Fernando', 'Gómez Paredes', 'Desarrollador Backend', 'PHP 8, Laravel, MySQL, desarrollo de APIs REST, Git, Eloquent',
                ['Desarrollador Web Junior', 'Módulos CRUD en PHP y Laravel, modelado de bases de datos MySQL y control de versiones con Git.', '2025-01-15', '2025-12-20'], [2, 0, 0, 0]],
            ['María José', 'Salas Vera', 'Programadora web', 'Desarrollo de servicios web RESTful con el framework Laravel, bases de datos relacionales MariaDB, control de versiones en GitHub, lenguaje PHP',
                ['Programadora', 'Implementé servicios RESTful y consultas con el ORM del framework para un sistema de inventarios.', '2024-03-01', null], [2, 0, 0, 0]],
            ['Ana Lucía', 'Torres Campos', 'Desarrolladora Full Stack', 'JavaScript, React, Node.js, Express, MongoDB, PHP básico, Git',
                ['Desarrolladora Full Stack', 'Aplicaciones SPA con React y APIs en Node.js.', '2023-06-01', null], [1, 2, 0, 0]],
            ['Diego Armando', 'Ruiz Flores', 'Frontend Developer', 'React, TypeScript, HTML5, CSS3, Tailwind, Git, consumo de APIs REST',
                ['Frontend Developer', 'Componentes reutilizables en React y consumo de servicios REST.', '2024-02-01', null], [0, 2, 0, 0]],
            ['Camila', 'Rojas Ñique', 'Diseñadora UI', 'Figma, diseño de interfaces, prototipado, HTML, CSS, nociones de JavaScript',
                ['Diseñadora UI', 'Prototipos de alta fidelidad y maquetación de pantallas.', '2023-01-10', '2025-08-30'], [0, 1, 0, 0]],
            ['Jorge Luis', 'Castro Peña', 'Analista de Datos Junior', 'SQL, Python, pandas, Power BI, Excel avanzado, estadística descriptiva',
                ['Practicante de BI', 'Reportes en Power BI y consultas SQL para el área comercial.', '2025-02-01', '2025-11-30'], [0, 0, 2, 0]],
            ['Rocío', 'Mejía Saldaña', 'Ingeniera Industrial', 'Análisis de indicadores, tablas dinámicas y macros en hojas de cálculo, dashboards en Tableau, consultas a bases de datos',
                ['Analista de Procesos', 'Seguimiento de indicadores de producción y tableros de control.', '2022-05-01', null], [0, 0, 1, 0]],
            ['Kevin', 'Huamán Ortiz', 'Científico de Datos', 'Python, scikit-learn, aprendizaje automático, SQL, visualización con Power BI, preparación y depuración de datos, inferencia estadística',
                ['Data Scientist', 'Modelos predictivos de churn y preparación de datasets.', '2023-09-01', null], [0, 0, 2, 0]],
            ['Patricia', 'León Villanueva', 'Administradora de Sistemas Linux', 'Administración de servidores Linux, contenedores Docker, pipelines de integración y despliegue continuo con GitLab, Amazon Web Services (EC2, S3), Prometheus y Grafana',
                ['SysAdmin', 'Automatización de despliegues y supervisión de servidores en la nube.', '2021-04-01', null], [0, 0, 0, 2]],
            ['Renato', 'Vargas Lino', 'DevOps Junior', 'Docker, Kubernetes, Linux, GitHub Actions, Azure, Git',
                ['DevOps Trainee', 'Pipelines en GitHub Actions y contenedores para microservicios.', '2025-03-01', null], [0, 0, 0, 1]],
            ['Sofía', 'Chávez Ríos', 'Técnica de Soporte', 'Mantenimiento de computadoras, redes LAN, Windows Server, atención a usuarios, Office',
                ['Soporte Técnico', 'Atención de incidencias y mantenimiento de equipos.', '2022-01-01', null], [0, 0, 0, 0]],
            ['Miguel Ángel', 'Paredes Soto', 'Contador', 'Contabilidad, Excel, SAP, tributación, estados financieros',
                ['Asistente Contable', 'Registro contable y declaraciones tributarias.', '2021-07-01', null], [0, 0, 0, 0]],
        ];

        // postulaciones de demostracion (indices de postulante por oferta)
        $demo = [1 => [0, 1, 2, 7, 10], 2 => [2, 3, 4], 3 => [5, 6, 7, 11], 4 => [8, 9, 10]];

        $perfiles = [];
        foreach ($postulantes as $i => $p) {
            $u = Usuario::create(['id_rol' => Rol::POSTULANTE, 'nombres' => $p[0], 'apellidos' => $p[1],
                'correo' => 'postulante' . ($i + 1) . '@demo.test', 'contrasena' => 'Demo2026!']);

            $perfil = Perfil::create(['id_usuario' => $u->id_usuario, 'titular' => $p[2], 'habilidades' => $p[3],
                'expectativa_laboral' => 'Crecer profesionalmente como ' . mb_strtolower($p[2]) . '.']);

            $perfil->experiencias()->create(['empresa' => 'Empresa sintética ' . ($i + 1), 'puesto' => $p[4][0],
                'descripcion' => $p[4][1], 'fecha_inicio' => $p[4][2], 'fecha_fin' => $p[4][3]]);
            $perfil->formaciones()->create(['institucion' => 'Universidad Nacional del Santa', 'grado_obtenido' => 'Bachiller en Ingeniería',
                'fecha_inicio' => '2018-04-01', 'fecha_fin' => '2023-12-20']);

            // etiqueta de relevancia (juicio experto preliminar) para TODAS las ofertas
            foreach ($p[5] as $k => $relevancia) {
                EvaluacionExperta::create(['id_oferta' => $o[$k + 1]->id_oferta, 'id_perfil' => $perfil->id_perfil,
                    'relevancia' => $relevancia, 'evaluador' => 'equipo (preliminar)']);
            }
            $perfiles[$i] = $perfil;
        }

        foreach ($demo as $nOferta => $indices) {
            foreach ($indices as $i) {
                Postulacion::create(['id_oferta' => $o[$nOferta]->id_oferta, 'id_perfil' => $perfiles[$i]->id_perfil]);
            }
        }
    }
}
