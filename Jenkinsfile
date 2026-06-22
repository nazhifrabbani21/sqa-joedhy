// ======================================================================
// Jenkinsfile — CI/CD Pipeline
// Aplikasi : Mahasiswa Baru USTI (SQA)
// Alur     : Checkout -> Lint -> White Box Test -> Black Box Gate -> Deploy
//
// Cara pakai:
//   1. Buat Job baru di Jenkins -> tipe "Pipeline"
//   2. Pilih "Pipeline script from SCM", arahkan ke repo yang berisi
//      file ini beserta mahasiswa_baru_usti2.php dan test_whitebox.php
//   3. Jalankan build (manual / via webhook saat push)
// ======================================================================

pipeline {
    agent any

    environment {
        APP_FILE   = 'mahasiswa_baru_usti2.php'
        TEST_FILE  = 'test_whitebox.php'
        DEPLOY_DIR = '/var/www/html'
    }

    stages {

        stage('Checkout') {
            steps {
                echo "Mengambil source code dari repository..."
                checkout scm
            }
        }

        stage('Lint PHP (Syntax Check)') {
            steps {
                echo "Memeriksa sintaks PHP pada ${APP_FILE}..."
                sh "php -l ${APP_FILE}"
            }
        }

        stage('White Box Testing') {
            steps {
                echo "Menjalankan white box test (branch coverage deteksiInput())..."
                sh "php ${TEST_FILE}"
            }
        }

        stage('Black Box Testing (Manual Gate)') {
            steps {
                echo "Black box testing (4 skenario: Karakter/Number/Kombinasi/Kosong)"
                echo "dilakukan manual oleh penguji melalui browser."
                input message: 'Apakah ke-4 skenario black box sudah dijalankan dan LULUS?', ok: 'Ya, lanjutkan Deploy'
            }
        }

        stage('Deploy') {
            steps {
                echo "Deploy ${APP_FILE} ke server (${DEPLOY_DIR})..."
                sh "cp ${APP_FILE} ${DEPLOY_DIR}/"
            }
        }
    }

    post {
        success {
            echo "Pipeline BERHASIL — Aplikasi Mahasiswa Baru USTI sudah ter-deploy."
        }
        failure {
            echo "Pipeline GAGAL — periksa log tahapan di atas."
        }
        always {
            echo "Build selesai pada: ${new Date()}"
        }
    }
}
