@extends('welcome')

@section('contenido')
    <div class="container-fluid">
        <div class="container-fluid p-0">
            <div class="row g-0">
                <div class="col-12 no-padding">
                <img src="/assets/img/cecofam/Banner-Cecofam-2025.jpg" alt="Banner CECOFAM" class="img-fluid w-100" style="max-height: 500px; object-fit: cover;">
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12 text-center mt-5">
                <img class="img rounded img-fluid me-3" src="/assets/img/cecofam/Logo-cecofam-2025.svg" alt="CECOFAM" style="">
{{--                  <h1 class="text-center fw-bold">CECOFAM</h1>
                <h4>Centro de Convivencia Familiar</h4> --}}
            </div>
        </div>
        <div class="mt-5 d-flex justify-content-center align-items-center">
            <div class="row w-100">
                <div class="col-md-12 d-flex justify-content-center">
                    <div class="col-md-9">
                        <p class="p-cecofam">
                            El Centro de Convivencia Familiar (CECOFAM), fue creado ponderando el interés superior de las
                            Niñas,
                            Niños y Adolescentes,
                            con el objetivo de ejercer su derecho de convivencia, entrando en funciones el 01 de enero de
                            2020;
                            siendo regulado en
                            el Código de Organización del Poder Judicial del Estado, mediante el Decreto número 263,
                            publicado en el Periódico Oficial No. 122, Tomo III de fecha 19 de agosto de 2020.
                        </p>
                    </div>
                </div>
                <div class="col-md-12 text-center mt-3">
                    <a href="/seccion/nosotros" class="btn btn-primary">Más información</a>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-md-12 bg-purple-cecofam d-flex p-3 align-items-center flex-wrap">
                <div class="col-md-6 p-3 hover-zoom">
                    <h2>Misión</h2>
                    <p>Promover y facilitar la convivencia paterno-filial en los casos en que se establezca un régimen de
                        visitas y convivencias supervisadas en pro del interés superior de las niñas, niños y adolescentes.</p>
                </div>
                <div class="col-md-6 p-3 hover-zoom">
                    <h2>Visión</h2>
                    <p>Ser un área de vinculación familiar ponderando el interés superior de las personas niñas, niños y
                        adolescentes (NNA) que se encuentran sujetas a controversias del orden familiar.</p>
                </div>
            </div>
        </div>
        <div class="row bg-green-cecofam">
            <div class="col-12  pb-5">
                <div class="d-flex flex-row align-items-center justify-content-center p-3">
                    <img class="rounded img-fluid me-3" src="/assets/img/cecofam/Ico-Servicios_1.svg" alt="CECOFAM"
                        style="width: 100px; height: auto;">
                    <h2 class="mb-0">Servicios</h2>
                </div>
                <!-- Lista de servicios -->
                <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-4 text-center align-items-center justify-content-center mb-3 mt-2">
                    <a href="/seccion/servicio" class="a-cecofam">
                        <div class="col hover-zoom">
                            <div class="d-flex flex-column align-items-center">
                                <img class="img-fluid mb-2" src="/assets/img/cecofam/Ico-entrega-recepcion_1.svg"
                                    alt="Visitas supervisadas" style="width: 35%; height: auto;">
                                <span>Convivencia Familiar Supervisada</span>
                            </div>
                        </div>
                    <a href="/seccion/servicio" class="a-cecofam">
                    <div class="col hover-zoom">
                        <div class="d-flex flex-column align-items-center">
                            <img class="img-fluid mb-2" src="/assets/img/cecofam/Ico-supervisada_1.svg"
                                alt="Visitas asistidas" style="width: 35%; height: auto;">
                            <span>Entrega-Recepción</span>
                        </div>
                    </div>
                    </a>
                    <a href="/seccion/servicio" class="a-cecofam">
                    <div class="col hover-zoom">
                        <div class="d-flex flex-column align-items-center">
                            <img class="img-fluid mb-2" src="/assets/img/cecofam/Ico-Videollamada_1.svg"
                                alt="Visitas no supervisadas" style="width: 35%; height: auto;">
                            <span>Convivencia Virtual Supervisada</span>
                        </div>
                    </div>
                </a>
                </div>
            </div>
            <div class="col-12 bg-green-cecofam pb-2">
                <div class="d-flex flex-row align-items-center justify-content-center p-3">
                    <h2 class="mb-0">Servicios Extraordinarios</h2>
                </div>
                <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-4 text-center align-items-center justify-content-center mb-3 mt-2">
                    <a class="a-cecofam" href="/seccion/servicio">
                    <div class="col hover-zoom">
                        <div class="d-flex flex-column align-items-center">
                            <img class="img-fluid mb-2" src="/assets/img/cecofam/Ico-Gesell_1.svg" alt="Reuniones familiares"
                                style="width: 35%; height: auto;">
                            <span>Cámara Gesell</span>
                        </div>
                    </div>
                    </a>
                </div>
            </div>
            <div class="col-12 mb-3 text-center">
                <a href="/seccion/servicio" class="btn btn-primary banner-btn">Ver más</a>
            </div>
        </div>    
    </div>

@endsection