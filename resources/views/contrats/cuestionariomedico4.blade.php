@extends('layouts.app')

@section('content')
    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-sm-12 col-lg-8 bg-white rounded shadow-lg p-4 p-md-5 mb-5">

                <div class="text-center mb-5 border-bottom pb-4">
                    <h2 class="h5 fw-bold text-uppercase text-secondary mb-2" style="letter-spacing: 2px;">Anexo 4</h2>
                    <h1 class="display-5 fw-bold text-uppercase text-primary">Cuestionario Médico</h1>
                </div>

                <div class="mb-4">
                    <label class="h5 text-secondary">Bienvenido(a):</label><br>
                    <span class="fw-bold fs-4 nombreTrabajador text-dark">
                        {{ isset($nombreCompleto) ? strtoupper($nombreCompleto) : 'COLABORADOR' }}
                    </span>
                </div>

                <div class="mb-5">
                    <div class="alert alert-info border-start border-primary border-5 py-4 px-4 bg-light shadow-sm"
                        role="alert">
                        <p class="fs-5 text-dark mb-0" style="line-height: 1.6;">
                            El presente cuestionario tiene por finalidad verificar la aptitud física, mental, funcional y
                            operativa del trabajador para desempeñar el puesto contratado, considerado un servicio de alto
                            nivel de responsabilidad y riesgo controlado, indispensable para la operación del Cliente.
                        </p>
                    </div>
                </div>

                <form method="POST" action="{{ route('medico.store') }}">
                    @csrf

                    <input type="hidden" name="idColaborador" value="{{ $idColaborador ?? 1 }}">

                    <div class="card border-0 bg-light shadow-sm mb-4">
                        <div class="card-body p-4">
                            <p class="h5 fw-bold text-dark mb-4">1. ¿Se encuentra actualmente bajo tratamiento médico,
                                farmacológico o terapéutico?</p>
                            <div class="row g-3 mb-3">
                                <div class="col-6">
                                    <input type="radio" class="btn-check" name="tratamiento_medico" id="q1_si" value="si" autocomplete="off" required
                                        value="si" autocomplete="off">
                                    <label class="btn btn-outline-primary w-100 py-3 fs-5 fw-bold" for="q1_si">Sí</label>
                                    
                                </div>
                                <div class="col-6">
                                   <input type="radio" class="btn-check" name="tratamiento_medico" id="q1_no" value="no" autocomplete="off" required
                                        value="no" autocomplete="off">
                                    <label class="btn btn-outline-primary w-100 py-3 fs-5 fw-bold" for="q1_no">No</label>
                                </div>
                            </div>
                            <div class="mt-3">
                                <label class="form-label small fw-bold text-uppercase text-secondary">Si respondió "Sí",
                                    detalle:</label>
                                <input type="text" name="detalle_tratamiento" class="form-control form-control-lg">
                            </div>
                        </div>
                    </div>

                    <div class="card border-0 bg-light shadow-sm mb-4">
                        <div class="card-body p-4">
                            <p class="h5 fw-bold text-dark mb-2">2. ¿Padece alguna enfermedad crónica, degenerativa o de
                                control permanente?</p>
                            <p class="text-muted mb-4">(Por ejemplo: Diabetes, hipertensión, cardiopatías, arritmias,
                                epilepsia, enfermedades tiroideas, cáncer, etc)</p>
                            <div class="row g-3 mb-3">
                                <div class="col-6">
                                    <input type="radio" class="btn-check" name="enfermedad_cronica" id="q2_si"
                                        value="si" autocomplete="off">
                                    <label class="btn btn-outline-primary w-100 py-3 fs-5 fw-bold" for="q2_si">Sí</label>
                                </div>
                                <div class="col-6">
                                    <input type="radio" class="btn-check" name="enfermedad_cronica" id="q2_no"
                                        value="no" autocomplete="off">
                                    <label class="btn btn-outline-primary w-100 py-3 fs-5 fw-bold" for="q2_no">No</label>
                                </div>
                            </div>
                            <div class="mt-3">
                                <label class="form-label small fw-bold text-uppercase text-secondary">Si respondió "Sí",
                                    especifique cuál:</label>
                                <input type="text" name="especifique_enfermedad" class="form-control form-control-lg">
                            </div>
                        </div>
                    </div>

                    <div class="card border-0 bg-light shadow-sm mb-4">
                        <div class="card-body p-4">
                            <p class="h5 fw-bold text-dark mb-4">3. ¿Ha sido hospitalizado o intervenido quirúrgicamente en
                                los últimos 5 años?</p>
                            <div class="row g-3 mb-3">
                                <div class="col-6">
                                    <input type="radio" class="btn-check" name="q1_hospitalizado" id="q3_si"
                                        value="si" autocomplete="off">
                                    <label class="btn btn-outline-primary w-100 py-3 fs-5 fw-bold" for="q3_si">Sí</label>
                                </div>
                                <div class="col-6">
                                    <input type="radio" class="btn-check" name="q1_hospitalizado" id="q3_no"
                                        value="no" autocomplete="off">
                                    <label class="btn btn-outline-primary w-100 py-3 fs-5 fw-bold" for="q3_no">No</label>
                                </div>
                            </div>
                            <div class="mt-3">
                                <label class="form-label small fw-bold text-uppercase text-secondary">Motivo:</label>
                                <input type="text" name="q1_motivo" class="form-control form-control-lg">
                            </div>
                        </div>
                    </div>

                    <div class="card border-0 bg-light shadow-sm mb-4">
                        <div class="card-body p-4">
                            <p class="h5 fw-bold text-dark mb-4">4. ¿Consume medicamentos que causen somnolencia, alteren
                                reflejos, disminuyan la concentración o afecten el estado de alerta?</p>
                            <div class="row g-3 mb-3">
                                <div class="col-6">
                                    <input type="radio" class="btn-check" name="q2_medicamentos" id="q4_si"
                                        value="si" autocomplete="off">
                                    <label class="btn btn-outline-primary w-100 py-3 fs-5 fw-bold"
                                        for="q4_si">Sí</label>
                                </div>
                                <div class="col-6">
                                    <input type="radio" class="btn-check" name="q2_medicamentos" id="q4_no"
                                        value="no" autocomplete="off">
                                    <label class="btn btn-outline-primary w-100 py-3 fs-5 fw-bold"
                                        for="q4_no">No</label>
                                </div>
                            </div>
                            <div class="mt-3">
                                <label class="form-label small fw-bold text-uppercase text-secondary">Indique
                                    cuáles:</label>
                                <input type="text" name="q2_cuales_medicamentos" class="form-control form-control-lg">
                            </div>
                        </div>
                    </div>

                    <div class="card border-0 bg-light shadow-sm mb-4">
                        <div class="card-body p-4">
                            <p class="h5 fw-bold text-dark mb-4">5. ¿Puede permanecer de pie de manera continua durante
                                turnos prolongados?</p>
                            <div class="row g-3">
                                <div class="col-6">
                                    <input type="radio" class="btn-check" name="q5_pie_continuo" id="q5_si"
                                        value="si" autocomplete="off">
                                    <label class="btn btn-outline-primary w-100 py-3 fs-5 fw-bold"
                                        for="q5_si">Sí</label>
                                </div>
                                <div class="col-6">
                                    <input type="radio" class="btn-check" name="q5_pie_continuo" id="q5_no"
                                        value="no" autocomplete="off">
                                    <label class="btn btn-outline-primary w-100 py-3 fs-5 fw-bold"
                                        for="q5_no">No</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card border-0 bg-light shadow-sm mb-4">
                        <div class="card-body p-4">
                            <p class="h5 fw-bold text-dark mb-4">6. ¿Puede caminar constantemente en áreas amplias y
                                desplazarse en escaleras sin limitación?</p>
                            <div class="row g-3">
                                <div class="col-6">
                                    <input type="radio" class="btn-check" name="q6_caminar" id="q6_si"
                                        value="si" autocomplete="off">
                                    <label class="btn btn-outline-primary w-100 py-3 fs-5 fw-bold"
                                        for="q6_si">Sí</label>
                                </div>
                                <div class="col-6">
                                    <input type="radio" class="btn-check" name="q6_caminar" id="q6_no"
                                        value="no" autocomplete="off">
                                    <label class="btn btn-outline-primary w-100 py-3 fs-5 fw-bold"
                                        for="q6_no">No</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card border-0 bg-light shadow-sm mb-4">
                        <div class="card-body p-4">
                            <p class="h5 fw-bold text-dark mb-3">7. ¿Presenta cualquier restricción o limitación física
                                para realizar actividades como:</p>
                            <ul class="list-unstyled bg-white p-3 rounded border mb-4 fs-5 text-secondary">
                                <li class="mb-2">&bull; desplazamiento continuo</li>
                                <li class="mb-2">&bull; carrera ligera</li>
                                <li class="mb-2">&bull; subir y bajar escaleras</li>
                                <li class="mb-2">&bull; reaccionar ante emergencias</li>
                                <li>&bull; brindar apoyo en evacuaciones?</li>
                            </ul>
                            <div class="row g-3 mb-3">
                                <div class="col-6">
                                    <input type="radio" class="btn-check" name="q7_limitacion" id="q7_si"
                                        value="si" autocomplete="off">
                                    <label class="btn btn-outline-primary w-100 py-3 fs-5 fw-bold"
                                        for="q7_si">Sí</label>
                                </div>
                                <div class="col-6">
                                    <input type="radio" class="btn-check" name="q7_limitacion" id="q7_no"
                                        value="no" autocomplete="off">
                                    <label class="btn btn-outline-primary w-100 py-3 fs-5 fw-bold"
                                        for="q7_no">No</label>
                                </div>
                            </div>
                            <div class="mt-3">
                                <label class="form-label small fw-bold text-uppercase text-secondary">En caso afirmativo,
                                    describa:</label>
                                <input type="text" name="q7_descripcion_limitacion"
                                    class="form-control form-control-lg">
                            </div>
                        </div>
                    </div>

                    <div class="card border-0 bg-light shadow-sm mb-4">
                        <div class="card-body p-4">
                            <p class="h5 fw-bold text-dark mb-4">8. ¿Ha sido diagnosticado con obesidad severa o mórbida, o
                                con alguna condición que limite la movilidad, resistencia, equilibrio o capacidad?</p>
                            <div class="row g-3">
                                <div class="col-6">
                                    <input type="radio" class="btn-check" name="q8_obesidad" id="q8_si"
                                        value="si" autocomplete="off">
                                    <label class="btn btn-outline-primary w-100 py-3 fs-5 fw-bold"
                                        for="q8_si">Sí</label>
                                </div>
                                <div class="col-6">
                                    <input type="radio" class="btn-check" name="q8_obesidad" id="q8_no"
                                        value="no" autocomplete="off">
                                    <label class="btn btn-outline-primary w-100 py-3 fs-5 fw-bold"
                                        for="q8_no">No</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card border-0 bg-light shadow-sm mb-4">
                        <div class="card-body p-4">
                            <p class="h5 fw-bold text-dark mb-4">9. ¿Ha presentado episodios de desmayos, síncopes, mareos,
                                convulsiones o pérdida de estabilidad?</p>
                            <div class="row g-3">
                                <div class="col-6">
                                    <input type="radio" class="btn-check" name="q9_desmayos" id="q9_si"
                                        value="si" autocomplete="off">
                                    <label class="btn btn-outline-primary w-100 py-3 fs-5 fw-bold"
                                        for="q9_si">Sí</label>
                                </div>
                                <div class="col-6">
                                    <input type="radio" class="btn-check" name="q9_desmayos" id="q9_no"
                                        value="no" autocomplete="off">
                                    <label class="btn btn-outline-primary w-100 py-3 fs-5 fw-bold"
                                        for="q9_no">No</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card border-0 bg-light shadow-sm mb-4">
                        <div class="card-body p-4">
                            <p class="h5 fw-bold text-dark mb-4">10. ¿Padece enfermedades respiratorias o cardiacas que
                                limiten esfuerzo físico (asma severa, EPOC, apnea del sueño, arritmias, insuficiencia
                                cardiaca, etc.)?</p>
                            <div class="row g-3">
                                <div class="col-6">
                                    <input type="radio" class="btn-check" name="q10_respiratorias" id="q10_si"
                                        value="si" autocomplete="off">
                                    <label class="btn btn-outline-primary w-100 py-3 fs-5 fw-bold"
                                        for="q10_si">Sí</label>
                                </div>
                                <div class="col-6">
                                    <input type="radio" class="btn-check" name="q10_respiratorias" id="q10_no"
                                        value="no" autocomplete="off">
                                    <label class="btn btn-outline-primary w-100 py-3 fs-5 fw-bold"
                                        for="q10_no">No</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card border-0 bg-light shadow-sm mb-4">
                        <div class="card-body p-4">
                            <p class="h5 fw-bold text-dark mb-4">11. ¿Tiene problemas de visión (aún con lentes) que
                                dificulten la identificación de superficies, alturas, obstáculos o lectura de bitácoras?</p>
                            <div class="row g-3">
                                <div class="col-6">
                                    <input type="radio" class="btn-check" name="q11_vision" id="q11_si"
                                        value="si" autocomplete="off">
                                    <label class="btn btn-outline-primary w-100 py-3 fs-5 fw-bold"
                                        for="q11_si">Sí</label>
                                </div>
                                <div class="col-6">
                                    <input type="radio" class="btn-check" name="q11_vision" id="q11_no"
                                        value="no" autocomplete="off">
                                    <label class="btn btn-outline-primary w-100 py-3 fs-5 fw-bold"
                                        for="q11_no">No</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card border-0 bg-light shadow-sm mb-4">
                        <div class="card-body p-4">
                            <p class="h5 fw-bold text-dark mb-4">12. ¿Padece visión doble, pérdida de enfoque, glaucoma,
                                fotofobia severa o dificultades similares?</p>
                            <div class="row g-3">
                                <div class="col-6">
                                    <input type="radio" class="btn-check" name="q12_vision_doble" id="q12_si"
                                        value="si" autocomplete="off">
                                    <label class="btn btn-outline-primary w-100 py-3 fs-5 fw-bold"
                                        for="q12_si">Sí</label>
                                </div>
                                <div class="col-6">
                                    <input type="radio" class="btn-check" name="q12_vision_doble" id="q12_no"
                                        value="no" autocomplete="off">
                                    <label class="btn btn-outline-primary w-100 py-3 fs-5 fw-bold"
                                        for="q12_no">No</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card border-0 bg-light shadow-sm mb-4">
                        <div class="card-body p-4">
                            <p class="h5 fw-bold text-dark mb-4">13. ¿Presenta pérdida auditiva que dificulte escuchar
                                instrucciones, alertas o señales de advertencia?</p>
                            <div class="row g-3">
                                <div class="col-6">
                                    <input type="radio" class="btn-check" name="q13_auditiva" id="q13_si"
                                        value="si" autocomplete="off">
                                    <label class="btn btn-outline-primary w-100 py-3 fs-5 fw-bold"
                                        for="q13_si">Sí</label>
                                </div>
                                <div class="col-6">
                                    <input type="radio" class="btn-check" name="q13_auditiva" id="q13_no"
                                        value="no" autocomplete="off">
                                    <label class="btn btn-outline-primary w-100 py-3 fs-5 fw-bold"
                                        for="q13_no">No</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card border-0 bg-light shadow-sm mb-4">
                        <div class="card-body p-4">
                            <p class="h5 fw-bold text-dark mb-4">14. ¿Tiene problemas de coordinación motriz, reflejos
                                lentos o movimientos involuntarios?</p>
                            <div class="row g-3">
                                <div class="col-6">
                                    <input type="radio" class="btn-check" name="q14_coordinacion" id="q14_si"
                                        value="si" autocomplete="off">
                                    <label class="btn btn-outline-primary w-100 py-3 fs-5 fw-bold"
                                        for="q14_si">Sí</label>
                                </div>
                                <div class="col-6">
                                    <input type="radio" class="btn-check" name="q14_coordinacion" id="q14_no"
                                        value="no" autocomplete="off">
                                    <label class="btn btn-outline-primary w-100 py-3 fs-5 fw-bold"
                                        for="q14_no">No</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card border-0 bg-light shadow-sm mb-4">
                        <div class="card-body p-4">
                            <p class="h5 fw-bold text-dark mb-4">15. ¿Ha sido diagnosticado con algún padecimiento
                                psicológico o psiquiátrico que afecte su desempeño laboral?</p>
                            <div class="row g-3">
                                <div class="col-6">
                                    <input type="radio" class="btn-check" name="q15_psicologico" id="q15_si"
                                        value="si" autocomplete="off">
                                    <label class="btn btn-outline-primary w-100 py-3 fs-5 fw-bold"
                                        for="q15_si">Sí</label>
                                </div>
                                <div class="col-6">
                                    <input type="radio" class="btn-check" name="q15_psicologico" id="q15_no"
                                        value="no" autocomplete="off">
                                    <label class="btn btn-outline-primary w-100 py-3 fs-5 fw-bold"
                                        for="q15_no">No</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card border-0 bg-light shadow-sm mb-4">
                        <div class="card-body p-4">
                            <p class="h5 fw-bold text-dark mb-4">16. ¿Ha recibido tratamiento psicológico o psiquiátrico en
                                los últimos 5 años?</p>
                            <div class="row g-3 mb-3">
                                <div class="col-6">
                                    <input type="radio" class="btn-check" name="q16_tratamiento" id="q16_si"
                                        value="si" autocomplete="off">
                                    <label class="btn btn-outline-primary w-100 py-3 fs-5 fw-bold"
                                        for="q16_si">Sí</label>
                                </div>
                                <div class="col-6">
                                    <input type="radio" class="btn-check" name="q16_tratamiento" id="q16_no"
                                        value="no" autocomplete="off">
                                    <label class="btn btn-outline-primary w-100 py-3 fs-5 fw-bold"
                                        for="q16_no">No</label>
                                </div>
                            </div>
                            <div class="mt-3">
                                <label class="form-label small fw-bold text-uppercase text-secondary">Detalle:</label>
                                <input type="text" name="q16_detalle_tratamiento"
                                    class="form-control form-control-lg">
                            </div>
                        </div>
                    </div>

                    <div class="card border-0 bg-light shadow-sm mb-4">
                        <div class="card-body p-4">
                            <p class="h5 fw-bold text-dark mb-4">17. ¿Presenta dificultad para controlar el estrés, la
                                ansiedad o la irritabilidad durante jornadas laborales exigentes?</p>
                            <div class="row g-3">
                                <div class="col-6">
                                    <input type="radio" class="btn-check" name="q17_estres" id="q17_si"
                                        value="si" autocomplete="off">
                                    <label class="btn btn-outline-primary w-100 py-3 fs-5 fw-bold"
                                        for="q17_si">Sí</label>
                                </div>
                                <div class="col-6">
                                    <input type="radio" class="btn-check" name="q17_estres" id="q17_no"
                                        value="no" autocomplete="off">
                                    <label class="btn btn-outline-primary w-100 py-3 fs-5 fw-bold"
                                        for="q17_no">No</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card border-0 bg-light shadow-sm mb-4">
                        <div class="card-body p-4">
                            <p class="h5 fw-bold text-dark mb-4">18. ¿Consume alcohol de manera frecuente (3 o más veces
                                por semana)?</p>
                            <div class="row g-3">
                                <div class="col-6">
                                    <input type="radio" class="btn-check" name="q18_alcohol" id="q18_si"
                                        value="si" autocomplete="off">
                                    <label class="btn btn-outline-primary w-100 py-3 fs-5 fw-bold"
                                        for="q18_si">Sí</label>
                                </div>
                                <div class="col-6">
                                    <input type="radio" class="btn-check" name="q18_alcohol" id="q18_no"
                                        value="no" autocomplete="off">
                                    <label class="btn btn-outline-primary w-100 py-3 fs-5 fw-bold"
                                        for="q18_no">No</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card border-0 bg-light shadow-sm mb-4">
                        <div class="card-body p-4">
                            <p class="h5 fw-bold text-dark mb-4">19. ¿Ha utilizado o consumido sustancias psicotrópicas,
                                estupefacientes o drogas ilegales?</p>
                            <div class="row g-3">
                                <div class="col-6">
                                    <input type="radio" class="btn-check" name="q19_sustancias" id="q19_si"
                                        value="si" autocomplete="off">
                                    <label class="btn btn-outline-primary w-100 py-3 fs-5 fw-bold"
                                        for="q19_si">Sí</label>
                                </div>
                                <div class="col-6">
                                    <input type="radio" class="btn-check" name="q19_sustancias" id="q19_no"
                                        value="no" autocomplete="off">
                                    <label class="btn btn-outline-primary w-100 py-3 fs-5 fw-bold"
                                        for="q19_no">No</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card border-0 bg-light shadow-sm mb-4">
                        <div class="card-body p-4">
                            <p class="h5 fw-bold text-dark mb-4">20. ¿Se encuentra o ha estado en tratamiento por
                                adicciones?</p>
                            <div class="row g-3">
                                <div class="col-6">
                                    <input type="radio" class="btn-check" name="q20_adicciones" id="q20_si"
                                        value="si" autocomplete="off">
                                    <label class="btn btn-outline-primary w-100 py-3 fs-5 fw-bold"
                                        for="q20_si">Sí</label>
                                </div>
                                <div class="col-6">
                                    <input type="radio" class="btn-check" name="q20_adicciones" id="q20_no"
                                        value="no" autocomplete="off">
                                    <label class="btn btn-outline-primary w-100 py-3 fs-5 fw-bold"
                                        for="q20_no">No</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card bg-light border-0 shadow-sm mb-4 rounded-4">
                        <div class="card-body p-4">
                            <p class="h5 fw-bold text-dark mb-4">21. ¿Ha tenido problemas laborales o personales derivados
                                del consumo de alcohol, medicamentos o sustancias?</p>
                            <div class="row g-3">
                                <div class="col-6">
                                    <input type="radio" class="btn-check" name="q21_problemas_consumo" id="q21_si"
                                        value="si">
                                    <label class="btn btn-outline-primary w-100 py-3 fw-bold fs-5 rounded-3"
                                        for="q21_si">Sí</label>
                                </div>
                                <div class="col-6">
                                    <input type="radio" class="btn-check" name="q21_problemas_consumo" id="q21_no"
                                        value="no">
                                    <label class="btn btn-outline-primary w-100 py-3 fw-bold fs-5 rounded-3"
                                        for="q21_no">No</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card bg-light border-0 shadow-sm mb-4 rounded-4">
                        <div class="card-body p-4">
                            <p class="h5 fw-bold text-dark mb-4">22. ¿Ha sufrido accidentes laborales o personales que
                                actualmente limiten su desempeño?</p>
                            <div class="row g-3 mb-3">
                                <div class="col-6">
                                    <input type="radio" class="btn-check" name="q22_accidentes" id="q22_si"
                                        value="si">
                                    <label class="btn btn-outline-primary w-100 py-3 fw-bold fs-5 rounded-3"
                                        for="q22_si">Sí</label>
                                </div>
                                <div class="col-6">
                                    <input type="radio" class="btn-check" name="q22_accidentes" id="q22_no"
                                        value="no">
                                    <label class="btn btn-outline-primary w-100 py-3 fw-bold fs-5 rounded-3"
                                        for="q22_no">No</label>
                                </div>
                            </div>
                            <div>
                                <label class="form-label fw-bold text-uppercase text-secondary small">Detalle:</label>
                                <input type="text" name="q22_detalle_accidentes"
                                    class="form-control form-control-lg border-2 shadow-none">
                            </div>
                        </div>
                    </div>

                    <div class="card bg-light border-0 shadow-sm mb-4 rounded-4">
                        <div class="card-body p-4">
                            <p class="h5 fw-bold text-dark mb-4">23. ¿Ha presentado lesiones en columna, rodillas,
                                tobillos, cadera, hombros o extremidades que afecten movilidad o fuerza?</p>
                            <div class="row g-3">
                                <div class="col-6">
                                    <input type="radio" class="btn-check" name="q23_lesiones" id="q23_si"
                                        value="si">
                                    <label class="btn btn-outline-primary w-100 py-3 fw-bold fs-5 rounded-3"
                                        for="q23_si">Sí</label>
                                </div>
                                <div class="col-6">
                                    <input type="radio" class="btn-check" name="q23_lesiones" id="q23_no"
                                        value="no">
                                    <label class="btn btn-outline-primary w-100 py-3 fw-bold fs-5 rounded-3"
                                        for="q23_no">No</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card bg-light border-0 shadow-sm mb-4 rounded-4">
                        <div class="card-body p-4">
                            <p class="h5 fw-bold text-dark mb-4">24. ¿Se considera actualmente apto para realizar funciones
                                propias del puesto para el que fue contratado?</p>
                            <div class="row g-3">
                                <div class="col-6">
                                    <input type="radio" class="btn-check" name="q24_apto" id="q24_si"
                                        value="si">
                                    <label class="btn btn-outline-primary w-100 py-3 fw-bold fs-5 rounded-3"
                                        for="q24_si">Sí</label>
                                </div>
                                <div class="col-6">
                                    <input type="radio" class="btn-check" name="q24_apto" id="q24_no"
                                        value="no">
                                    <label class="btn btn-outline-primary w-100 py-3 fw-bold fs-5 rounded-3"
                                        for="q24_no">No</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card bg-light border-0 shadow-sm mb-4 rounded-4">
                        <div class="card-body p-4">
                            <p class="h5 fw-bold text-dark mb-4">25. ¿Cuenta con la condición física necesaria para
                                mantener un ritmo de trabajo sostenido durante la jornada?</p>
                            <div class="row g-3">
                                <div class="col-6">
                                    <input type="radio" class="btn-check" name="q25_condicion" id="q25_si"
                                        value="si">
                                    <label class="btn btn-outline-primary w-100 py-3 fw-bold fs-5 rounded-3"
                                        for="q25_si">Sí</label>
                                </div>
                                <div class="col-6">
                                    <input type="radio" class="btn-check" name="q25_condicion" id="q25_no"
                                        value="no">
                                    <label class="btn btn-outline-primary w-100 py-3 fw-bold fs-5 rounded-3"
                                        for="q25_no">No</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card bg-light border-0 shadow-sm mb-4 rounded-4">
                        <div class="card-body p-4">
                            <p class="h5 fw-bold text-dark mb-4">26. ¿Presenta alguna condición médica que pudiera
                                agravarse durante el ejercicio de funciones?</p>
                            <div class="row g-3 mb-3">
                                <div class="col-6">
                                    <input type="radio" class="btn-check" name="q26_condicion_medica" id="q26_si"
                                        value="si">
                                    <label class="btn btn-outline-primary w-100 py-3 fw-bold fs-5 rounded-3"
                                        for="q26_si">Sí</label>
                                </div>
                                <div class="col-6">
                                    <input type="radio" class="btn-check" name="q26_condicion_medica" id="q26_no"
                                        value="no">
                                    <label class="btn btn-outline-primary w-100 py-3 fw-bold fs-5 rounded-3"
                                        for="q26_no">No</label>
                                </div>
                            </div>
                            <div>
                                <label class="form-label fw-bold text-uppercase text-secondary small">Especifique:</label>
                                <input type="text" name="q26_especifique"
                                    class="form-control form-control-lg border-2 shadow-none">
                            </div>
                        </div>
                    </div>

                    <div class="mb-4 mt-5">
                        <div class="bg-danger bg-opacity-10 border-start border-danger border-4 p-4 rounded-end">
                            <h3 class="fw-bold text-danger mb-2">Cuestionario de Alergias</h3>
                            <p class="fs-5 text-dark mb-0">Por favor, responda con detalle a las siguientes preguntas
                                relacionadas con alergias y sensibilidades.</p>
                        </div>
                    </div>

                    <div class="card bg-light border-0 shadow-sm mb-4 rounded-4">
                        <div class="card-body p-4">
                            <p class="h5 fw-bold text-dark mb-4">1. ¿Presenta alergia, sensibilidad o reacción adversa a
                                algún producto de limpieza, químico, desinfectante o solvente?</p>
                            <div class="row g-3 mb-3">
                                <div class="col-6">
                                    <input type="radio" class="btn-check" name="a1_alergia_quimicos" id="a1_si"
                                        value="si">
                                    <label class="btn btn-outline-danger w-100 py-3 fw-bold fs-5 rounded-3"
                                        for="a1_si">Sí</label>
                                </div>
                                <div class="col-6">
                                    <input type="radio" class="btn-check" name="a1_alergia_quimicos" id="a1_no"
                                        value="no">
                                    <label class="btn btn-outline-danger w-100 py-3 fw-bold fs-5 rounded-3"
                                        for="a1_no">No</label>
                                </div>
                            </div>
                            <div>
                                <label class="form-label fw-bold text-uppercase text-secondary small">En caso afirmativo,
                                    especifique:</label>
                                <input type="text" name="a1_especifique_alergia"
                                    class="form-control form-control-lg border-2 shadow-none border-danger-subtle focus-ring focus-ring-danger">
                            </div>
                        </div>
                    </div>

                    <div class="card bg-light border-0 shadow-sm mb-4 rounded-4">
                        <div class="card-body p-4">
                            <p class="h5 fw-bold text-dark mb-4">2. ¿Es alérgico(a) o sensible a jabones, detergentes,
                                cloro, amoníaco, desengrasantes, ácidos, aromatizantes o sanitizantes?</p>
                            <div class="row g-3 mb-3">
                                <div class="col-6">
                                    <input type="radio" class="btn-check" name="a2_sensible_jabones" id="a2_si"
                                        value="si">
                                    <label class="btn btn-outline-danger w-100 py-3 fw-bold fs-5 rounded-3"
                                        for="a2_si">Sí</label>
                                </div>
                                <div class="col-6">
                                    <input type="radio" class="btn-check" name="a2_sensible_jabones" id="a2_no"
                                        value="no">
                                    <label class="btn btn-outline-danger w-100 py-3 fw-bold fs-5 rounded-3"
                                        for="a2_no">No</label>
                                </div>
                            </div>
                            <div>
                                <label class="form-label fw-bold text-uppercase text-secondary small">Indique
                                    cuáles:</label>
                                <input type="text" name="a2_cuales_jabones"
                                    class="form-control form-control-lg border-2 shadow-none border-danger-subtle focus-ring focus-ring-danger">
                            </div>
                        </div>
                    </div>

                    <div class="card bg-light border-0 shadow-sm mb-4 rounded-4">
                        <div class="card-body p-4">
                            <p class="h5 fw-bold text-dark mb-4">3. ¿Ha presentado reacciones cutáneas como comezón,
                                ronchas, enrojecimiento, ardor, dermatitis o ampollas al contacto con productos de limpieza?
                            </p>
                            <div class="row g-3 mb-3">
                                <div class="col-6">
                                    <input type="radio" class="btn-check" name="a3_reacciones_cutaneas" id="a3_si"
                                        value="si">
                                    <label class="btn btn-outline-danger w-100 py-3 fw-bold fs-5 rounded-3"
                                        for="a3_si">Sí</label>
                                </div>
                                <div class="col-6">
                                    <input type="radio" class="btn-check" name="a3_reacciones_cutaneas" id="a3_no"
                                        value="no">
                                    <label class="btn btn-outline-danger w-100 py-3 fw-bold fs-5 rounded-3"
                                        for="a3_no">No</label>
                                </div>
                            </div>
                            <div>
                                <label class="form-label fw-bold text-uppercase text-secondary small">Detalle:</label>
                                <input type="text" name="a3_detalle_reacciones"
                                    class="form-control form-control-lg border-2 shadow-none border-danger-subtle focus-ring focus-ring-danger">
                            </div>
                        </div>
                    </div>

                    <div class="card bg-light border-0 shadow-sm mb-4 rounded-4">
                        <div class="card-body p-4">
                            <p class="h5 fw-bold text-dark mb-4">4. ¿Ha presentado irritación ocular, lagrimeo excesivo,
                                visión borrosa o ardor en los ojos al manipular productos químicos?</p>
                            <div class="row g-3">
                                <div class="col-6">
                                    <input type="radio" class="btn-check" name="a4_irritacion_ocular" id="a4_si"
                                        value="si">
                                    <label class="btn btn-outline-danger w-100 py-3 fw-bold fs-5 rounded-3"
                                        for="a4_si">Sí</label>
                                </div>
                                <div class="col-6">
                                    <input type="radio" class="btn-check" name="a4_irritacion_ocular" id="a4_no"
                                        value="no">
                                    <label class="btn btn-outline-danger w-100 py-3 fw-bold fs-5 rounded-3"
                                        for="a4_no">No</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card bg-light border-0 shadow-sm mb-4 rounded-4">
                        <div class="card-body p-4">
                            <p class="h5 fw-bold text-dark mb-4">5. ¿Ha presentado dificultad respiratoria, tos, estornudos
                                frecuentes, opresión en el pecho o falta de aire al inhalar vapores de productos de
                                limpieza?</p>
                            <div class="row g-3">
                                <div class="col-6">
                                    <input type="radio" class="btn-check" name="a5_dificultad_respiratoria"
                                        id="a5_si" value="si">
                                    <label class="btn btn-outline-danger w-100 py-3 fw-bold fs-5 rounded-3"
                                        for="a5_si">Sí</label>
                                </div>
                                <div class="col-6">
                                    <input type="radio" class="btn-check" name="a5_dificultad_respiratoria"
                                        id="a5_no" value="no">
                                    <label class="btn btn-outline-danger w-100 py-3 fw-bold fs-5 rounded-3"
                                        for="a5_no">No</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card bg-light border-0 shadow-sm mb-4 rounded-4">
                        <div class="card-body p-4">
                            <p class="h5 fw-bold text-dark mb-4">6. ¿Cuenta con diagnóstico médico de alergia química,
                                dermatitis por contacto, asma inducida por químicos u otra condición relacionada?</p>
                            <div class="row g-3 mb-3">
                                <div class="col-6">
                                    <input type="radio" class="btn-check" name="a6_diagnostico_alergia" id="a6_si"
                                        value="si">
                                    <label class="btn btn-outline-danger w-100 py-3 fw-bold fs-5 rounded-3"
                                        for="a6_si">Sí</label>
                                </div>
                                <div class="col-6">
                                    <input type="radio" class="btn-check" name="a6_diagnostico_alergia" id="a6_no"
                                        value="no">
                                    <label class="btn btn-outline-danger w-100 py-3 fw-bold fs-5 rounded-3"
                                        for="a6_no">No</label>
                                </div>
                            </div>
                            <div>
                                <label class="form-label fw-bold text-uppercase text-secondary small">Especifique:</label>
                                <input type="text" name="a6_especifique_diagnostico"
                                    class="form-control form-control-lg border-2 shadow-none border-danger-subtle focus-ring focus-ring-danger">
                            </div>
                        </div>
                    </div>

                    <div class="card bg-light border-0 shadow-sm mb-4 rounded-4">
                        <div class="card-body p-4">
                            <p class="h5 fw-bold text-dark mb-4">7. ¿Requiere el uso de equipo de protección especial
                                (guantes específicos, mascarilla, gafas, respirador, cremas barrera) para manipular
                                productos de limpieza?</p>
                            <div class="row g-3 mb-3">
                                <div class="col-6">
                                    <input type="radio" class="btn-check" name="a7_equipo_proteccion" id="a7_si"
                                        value="si">
                                    <label class="btn btn-outline-danger w-100 py-3 fw-bold fs-5 rounded-3"
                                        for="a7_si">Sí</label>
                                </div>
                                <div class="col-6">
                                    <input type="radio" class="btn-check" name="a7_equipo_proteccion" id="a7_no"
                                        value="no">
                                    <label class="btn btn-outline-danger w-100 py-3 fw-bold fs-5 rounded-3"
                                        for="a7_no">No</label>
                                </div>
                            </div>
                            <div>
                                <label class="form-label fw-bold text-uppercase text-secondary small">Indique cuál:</label>
                                <input type="text" name="a7_cual_equipo"
                                    class="form-control form-control-lg border-2 shadow-none border-danger-subtle focus-ring focus-ring-danger">
                            </div>
                        </div>
                    </div>

                    <div class="card bg-light border-0 shadow-sm mb-4 rounded-4">
                        <div class="card-body p-4">
                            <p class="h5 fw-bold text-dark mb-4">8. ¿Alguna reacción alérgica previa le ha impedido
                                continuar labores o ha requerido atención médica?</p>
                            <div class="row g-3">
                                <div class="col-6">
                                    <input type="radio" class="btn-check" name="a8_reaccion_previa" id="a8_si"
                                        value="si">
                                    <label class="btn btn-outline-danger w-100 py-3 fw-bold fs-5 rounded-3"
                                        for="a8_si">Sí</label>
                                </div>
                                <div class="col-6">
                                    <input type="radio" class="btn-check" name="a8_reaccion_previa" id="a8_no"
                                        value="no">
                                    <label class="btn btn-outline-danger w-100 py-3 fw-bold fs-5 rounded-3"
                                        for="a8_no">No</label>
                                </div>
                            </div>
                            <label class="form-label fw-bold text-uppercase text-secondary small">Detalle:</label>
                            <input type="text" name="a8_detalle_reaccion"
                                class="form-control form-control-lg border-2 shadow-none border-danger-subtle focus-ring focus-ring-danger">
                        </div>
                    </div>

                    <div class="card border-2 border-secondary border-opacity-25 shadow-sm rounded-4 mt-5 mb-4 p-4 p-md-5">
                        <div class="card-body p-0">
                            <h3 class="fw-bold text-dark mb-4">II. DECLARACIÓN</h3>

                            <p class="text-secondary text-justify fs-5 mb-5" style="text-align: justify;">
                                Ser de nacionalidad mexicana, mayor de edad, identificado con credencial para votar expedida
                                por el INE, declaro bajo protesta de decir verdad que la información proporcionada en este
                                cuestionario es cierta, completa y corresponde a mi estado actual de salud, consciente de
                                que cualquier falsedad en la información proporcionada podrá dar lugar a la rescisión de mi
                                contrato sin responsabilidad para “LA EMPRESA”, conforme al artículo 47 fracción II de la
                                Ley Federal del Trabajo, en caso de detectarse posteriormente, procediendo únicamente con el
                                finiquito correspondiente al pago de mis irrenunciables conforme a derecho.


                            </p>

                            <div
                                class="col-12 col-md-6 col-lg-5 mx-auto text-center p-4 border rounded shadow-sm bg-light d-flex flex-column align-items-center">
                                <div class="mb-3 d-flex align-items-center justify-content-center"
                                    style="height: 150px; width: 100%;">
                                    <img src="{{ asset('storage/Datos_Colaborador/' . $idColaborador . '/historial/firmas_colaborador/firma_' . $idColaborador . '.png') }}"
                                        alt="Firma trabajador"
                                        style="max-height: 100%; max-width: 100%; object-fit: contain;">
                                </div>
                                <hr class="w-75 border-secondary">
                                <h5 class="fw-bold mb-1 text-uppercase text-dark">
                                    {{ $nombreCompleto }}
                                </h5>
                                <span class="text-muted small">TRABAJADOR</span>
                            </div>
                        </div>
                    </div>

                    <div class="text-center px-3 px-md-5 mb-5">
                        <p class="text-muted fst-italic small">
                            Este documento forma parte integrante del Contrato Individual de Trabajo y tiene carácter
                            obligatorio,
                            preventivo y confidencial. Su finalidad es garantizar la aptitud física, mental y profesional
                            del
                            personal, conforme a las disposiciones legales aplicables.
                        </p>
                    </div>

                    <div class="text-center mb-5 pb-5">
                        <button type="submit" class="btn btn-primary btn-lg px-5 py-3 fw-bold rounded-4 shadow w-100"
                            style="max-width: 300px;">
                            Guardar Cuestionario
                        </button>
                    </div>

                </form>
            </div>
        @endsection
