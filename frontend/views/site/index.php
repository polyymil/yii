<?php
/** @var yii\web\View $this */

$this->title = 'Ангарский Политехнический Техникум';
?>
<style>
    @import url('https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500&family=Open+Sans:wght@400;600&display=swap');
    
    body {
        font-family: 'Open Sans', sans-serif;
        background: linear-gradient(135deg, #fff8f0 0%, #ffefe0 100%);
        color: #333;
        line-height: 1.7;
        margin: 0;
        padding: 0;
    }
    
    .site-index {
        background: rgba(255, 255, 255, 0.95);
        border-radius: 25px;
        margin: 20px;
        max-width: 1400px;
        width: calc(100% - 40px);
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1);
        overflow: hidden;
        position: relative;
        border: 1px solid #ffe8d6;
    }
    
    .bg-transparent {
        background: linear-gradient(120deg, #ffb347 0%, #ffcc33 100%) !important;
        color: #5a2d0c;
        border-radius: 25px 25px 0 0 !important;
        margin: 20px 20px 0 20px !important;
        padding: 0 !important;
        border: none;
        position: relative;
        overflow: hidden;
    }
    
    .bg-transparent::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" preserveAspectRatio="none"><path d="M0,0 L100,0 L100,100 Z" fill="rgba(255,255,255,0.1)"/></svg>');
        background-size: cover;
    }
    
    .container-fluid {
        padding: 0 40px !important;
        max-width: 1300px;
        margin: 0 auto;
        position: relative;
        z-index: 1;
    }
    
    .display-4 {
        font-family: 'Roboto', sans-serif;
        font-weight: 600;
        letter-spacing: -0.5px;
        margin-bottom: 30px;
        color: #5a2d0c;
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.1);
        font-size: 3.2rem;
    }
    
    .fs-5 {
        font-family: 'Open Sans', sans-serif;
        font-weight: 400;
        font-size: 19px !important;
        line-height: 1.85;
        max-width: 1000px;
        margin: 0 auto;
        padding: 0 10px;
        color: #5a2d0c;
        text-shadow: 1px 1px 2px rgba(255, 255, 255, 0.5);
    }
    
    .fw-light {
        font-weight: 400 !important;
    }
    
    .py-5 {
        padding-top: 60px !important;
        padding-bottom: 60px !important;
    }
    
    .body-content {
        padding: 50px 60px;
        background: white;
        border-top: 2px solid #ffe8d6;
    }
    
    .row {
        margin-top: 30px;
        display: flex;
        justify-content: center;
        gap: 30px;
    }
    
    .col-lg-4 {
        background: linear-gradient(145deg, #fff9f3 0%, #fff0e6 100%);
        border-radius: 18px;
        padding: 35px 30px;
        flex: 1;
        min-width: 300px;
        max-width: 400px;
        box-shadow: 0 8px 25px rgba(255, 140, 0, 0.08);
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        border: 1px solid #ffddb3;
        position: relative;
        overflow: hidden;
    }
    
    .col-lg-4::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, #ffb347, #ffcc33);
    }
    
    .col-lg-4:hover {
        transform: translateY(-8px) scale(1.02);
        box-shadow: 0 15px 35px rgba(255, 140, 0, 0.15);
    }
    
    .col-lg-4 h2 {
        font-family: 'Roboto', sans-serif;
        color: #d35400;
        font-weight: 600;
        border-bottom: 3px solid #ffb347;
        padding-bottom: 15px;
        margin-bottom: 20px;
        font-size: 1.8rem;
    }
    
    .col-lg-4 p {
        color: #7d5a3b;
        margin-bottom: 25px;
        font-size: 16px;
    }
    
    .btn-outline-secondary {
        border: 2px solid #ffb347;
        color: #d35400;
        font-weight: 600;
        padding: 10px 25px;
        border-radius: 10px;
        transition: all 0.3s ease;
        background: rgba(255, 179, 71, 0.1);
        text-decoration: none;
        display: inline-block;
    }
    
    .btn-outline-secondary:hover {
        background: linear-gradient(90deg, #ffb347, #ffcc33);
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(255, 140, 0, 0.3);
    }
    
    @media (max-width: 1200px) {
        .row {
            flex-wrap: wrap;
        }
        
        .col-lg-4 {
            min-width: calc(50% - 30px);
        }
    }
    
    @media (max-width: 768px) {
        .site-index {
            margin: 10px;
            width: calc(100% - 20px);
            border-radius: 20px;
        }
        
        .bg-transparent {
            margin: 10px 10px 0 10px !important;
            border-radius: 20px 20px 0 0 !important;
        }
        
        .display-4 {
            font-size: 2.3rem;
        }
        
        .container-fluid {
            padding: 0 20px !important;
        }
        
        .col-lg-4 {
            min-width: 100%;
            margin: 0 0 20px 0;
        }
        
        .body-content {
            padding: 30px 25px;
        }
        
        .py-5 {
            padding-top: 40px !important;
            padding-bottom: 40px !important;
        }
        
        .fs-5 {
            font-size: 17px !important;
            line-height: 1.7;
        }
    }
    
    @media (max-width: 480px) {
        .display-4 {
            font-size: 1.9rem;
        }
        
        .body-content {
            padding: 25px 20px;
        }
        
        .col-lg-4 {
            padding: 25px 20px;
        }
        
        .col-lg-4 h2 {
            font-size: 1.6rem;
        }
    }
</style>

<div class="site-index">
    <div class="p-5 mb-4 bg-transparent rounded-3">
        <div class="container-fluid py-5 text-center">
            <h1 class="display-4">Ангарский Политехнический Техникум</h1>
            

            <p class="fs-5 fw-light">
                Ангарский политехнический техникум с 1947 года ведет подготовку специалистов для нефтехимической отрасли. 
                За время работы техникум не раз входил в топ-100 лучших ссузов России.<br><br>
                
                Для предоставления высококачественных образовательных услуг Ангарский политехнический техникум имеет 
                достойную материально-техническую базу, в состав которой входят учебные кабинеты, лаборатории 
                (по химической технологии нефти и газа, по нефтехимическому синтезу и др.), мастерские, библиотека, 
                столовая, спортивный и актовый залы.<br><br>
                
                Преподавательский коллектив АПТ состоит из высококвалифицированных специалистов — это и грамотные педагоги, 
                и мастера производственного обучения, обладающие высоким уровнем мастерства и умело передающие опыт 
                практической деятельности студентам.<br><br>
                
                В процессе обучения техникум активно взаимодействует с крупнейшими предприятиями региона, где выпускники 
                впоследствии начинают строить карьеру.
            </p>
           
        </div>
    </div>

    <div class="body-content">
        <div class="row">
            <div class="col-lg-4">
                <h2>Наша миссия</h2>
                <p>Подготовка высококвалифицированных специалистов для нефтехимической отрасли, 
                   соответствующих современным требованиям рынка труда и профессиональным стандартам. 
                   Мы стремимся к созданию образовательной среды, которая способствует развитию 
                   профессиональных компетенций и личностному росту студентов.</p>
                
            </div>
            <div class="col-lg-4">
                <h2>Образовательные программы</h2>
                <p>Мы предлагаем широкий спектр образовательных программ по техническим специальностям 
                   с акцентом на практическую подготовку и реальные производственные задачи. 
                   Современные лаборатории и оборудование позволяют студентам получать практические 
                   навыки, необходимые для успешной карьеры в промышленности.</p>
               
            </div>
            <div class="col-lg-4">
                <h2>Карьерные перспективы</h2>
                <p>Наши выпускники успешно трудоустраиваются на ведущих предприятиях региона 
                   и строят успешную карьеру в нефтехимической промышленности. Тесное сотрудничество 
                   с предприятиями-партнерами обеспечивает возможность прохождения практики 
                   и дальнейшего трудоустройства.</p>
                
            </div>
        </div>
    </div>
</div>
