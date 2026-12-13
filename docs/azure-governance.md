
# Azure Governance — AntriSehat (K05)

> Tugas Besar 2 Komputasi Awan | Semester Ganjil 2026/2027

Dokumentasi tata kelola infrastruktur Microsoft Azure untuk deployment aplikasi AntriSehat melalui Infrastructure as a Service (IaaS) dan Platform as a Service (PaaS).

Dokumen ini mencakup kesiapan subscription, pengelolaan resource, kontrol akses, pengendalian biaya, serta kebijakan pengelolaan infrastruktur Azure.

## 1. Azure Subscription

| Parameter          | Configuration                      |
| ------------------ | ---------------------------------- |
| Subscription       | Azure for Students                 |
| Subscription Owner | Devina Arulyantani Venensia Agustin |
| Status             | Active                             |
| Initial Credit     | $100                               |
| Available Credit   | $84                                |
| Credit Expiration  | 24 September 2027                  |
| Primary Region     | Indonesia Central                  |

Sisa kredit berdasarkan hasil pengecekan pada 12 Desember 2026. Subscription Azure for Students digunakan sebagai langganan utama untuk deployment AntriSehat.

## 2. Azure Readiness

### 2.1 Allowed Deployment Regions

Berdasarkan hasil verifikasi Azure Policy pada 12 Desember 2026 melalui Policy > Assignments > Allowed resource deployment regions, subscription Azure for Students mengizinkan deployment pada region berikut:

| Region            | Region ID          |
| ----------------- | ------------------ |
| Malaysia West     | `malaysiawest`     |
| Central India     | `centralindia`     |
| Indonesia Central | `indonesiacentral` |
| East Asia         | `eastasia`         |
| Korea Central     | `koreacentral`     |

Indonesia Central dipilih sebagai region utama deployment AntriSehat dan telah divalidasi melalui pengujian deployment Storage Account.

### 2.2 Preliminary Service Configuration

| Azure Service            | Planned Configuration              |
| ------------------------ | ---------------------------------- |
| Azure Virtual Machine    | Ubuntu Server, B2ats v2 (candidate) |
| Azure App Service        | Linux, F1 Free, Publish Code       |
| Azure Database for MySQL | Flexible Server, Burstable B1MS    |
| Azure Functions          | Timer Trigger, daily at 00:00 WIB  |

Konfigurasi tersebut merupakan rencana awal deployment berdasarkan panduan Tugas Besar 2.

Azure Functions direncanakan untuk memanggil endpoint reset antrean pada Web App setiap hari pukul 00.00 WIB sebagai implementasi Azure Challenge K05.

Konfigurasi akhir, ketersediaan layanan, SKU, kuota deployment, dan kelayakan jatah gratis akan dikonfirmasi bersama engineer terkait.

### 2.3 Resource Deployment Validation

Pengujian dilakukan pada 12 Desember 2026 menggunakan Storage Account untuk memvalidasi kemampuan subscription dalam melakukan deployment di Indonesia Central.

| Parameter         | Configuration                  |
| ----------------- | ------------------------------ |
| Resource Type     | Storage Account                |
| Resource Name     | `stk05antrisehattest`           |
| Resource Group    | `rg-k05-antrisehat`             |
| Region            | Indonesia Central              |
| Account Kind      | StorageV2                      |
| Performance       | Standard                       |
| Redundancy        | Locally Redundant Storage (LRS) |
| Deployment Status | Succeeded                      |
| Deletion Status   | Succeeded                      |

Storage Account berhasil dibuat tanpa kendala `RequestDisallowedByAzure` dan dihapus kembali setelah pengujian.

Pengujian ini mengonfirmasi keberhasilan deployment Storage Account di Indonesia Central. Ketersediaan layanan lainnya akan diverifikasi sesuai kebutuhan deployment.

## 3. Resource Group and Tagging

### 3.1 Resource Group

| Parameter      | Configuration      |
| -------------- | ------------------ |
| Resource Group | `rg-k05-antrisehat` |
| Subscription   | Azure for Students |
| Region         | Indonesia Central  |
| Created Date   | 10 Desember 2026   |
| Status         | Created            |

Resource group digunakan sebagai pusat pengelolaan seluruh resource IaaS, PaaS, dan Azure Challenge AntriSehat.

### 3.2 Resource Naming Convention

Penamaan resource menggunakan identitas kelompok K05 dan nama aplikasi AntriSehat untuk menjaga konsistensi pengelolaan infrastruktur.

| Resource              | Resource Name          | Status  |
| --------------------- | ---------------------- | ------- |
| Resource Group        | `rg-k05-antrisehat`     | Created |
| Virtual Machine       | `vm-k05-antrisehat`     | Planned |
| App Service Plan      | `asp-k05-antrisehat`    | Planned |
| Web App               | `web-k05-antrisehat`    | Planned |
| MySQL Flexible Server | `db-k05-antrisehat`     | Planned |
| Function App          | `func-k05-antrisehat`   | Planned |
| Budget                | `budget-k05-antrisehat` | Created |

Nama resource yang masih direncanakan dapat disesuaikan berdasarkan ketentuan penamaan Azure, ketersediaan nama, dan kebutuhan deployment.

### 3.3 Resource Tagging

| Tag Name     | Tag Value        |
| ------------ | ---------------- |
| `kelompok`   | `K05`            |
| `matakuliah` | `komputasi-awan` |

Kedua tag telah diterapkan pada resource group dan Storage Account pengujian.

Setiap resource deployment yang mendukung tagging wajib menggunakan tag yang sama untuk memudahkan identifikasi, pemantauan biaya, dan pengelolaan resource kelompok.

Tag pada resource group tidak otomatis diwariskan kepada resource di dalamnya.

## 4. Identity and Access Management (IAM)

Hak akses anggota kelompok dikelola menggunakan Azure Role-Based Access Control (RBAC) berdasarkan tanggung jawab masing-masing.

| Team Member                        | Project Role                           | Azure Role  |
| ---------------------------------- | -------------------------------------- | ----------- |
| Devina Arulyantani Venensia Agustin | Cloud Lead                             | Owner       |
| Aura Iftitah                       | IaaS Engineer                          | Contributor |
| Muhammad Zacky Hafiansyah          | PaaS Engineer                          | Contributor |
| Alysha Refa Eka Salsabila          | Azure Challenge Engineer & Tech Writer | Contributor |

### Access Configuration

- Hak akses Owner diwarisi dari subscription Azure for Students.
- Hak akses Contributor diberikan pada scope resource group `rg-k05-antrisehat`, bukan pada seluruh subscription.
- Role assignment menggunakan tipe Active dengan durasi Permanent.
- Contributor dapat membuat, mengubah, dan menghapus resource sesuai hak akses yang diberikan, tetapi tidak dapat memberikan hak akses RBAC kepada pengguna lain.

Role assignment telah berhasil dikonfigurasi. Verifikasi akses melalui akun Azure masing-masing anggota masih menunggu konfirmasi.

## 5. Budget and Cost Management

### 5.1 Budget Configuration

| Parameter       | Configuration          |
| --------------- | ---------------------- |
| Budget Name     | `budget-k05-antrisehat` |
| Scope           | `rg-k05-antrisehat`     |
| Monthly Budget  | $10                    |
| Reset Period    | Monthly                |
| Start Date      | 1 Desember 2026        |
| Expiration Date | 31 Januari 2027        |
| Alert Type      | Actual Cost            |
| Notification    | Email Cloud Lead       |

### 5.2 Budget Alerts

| Threshold | Actual Cost | Action             |
| --------: | ----------: | ------------------ |
|       50% |          $5 | Email notification |
|       90% |          $9 | Email notification |

Budget digunakan untuk memantau biaya aktual resource kelompok dan memberikan notifikasi ketika biaya mencapai batas yang ditentukan.

Budget merupakan mekanisme pemantauan dan notifikasi, bukan batas biaya yang menghentikan resource secara otomatis.

## 6. Preliminary VM Cost Estimation

Estimasi biaya komputasi Virtual Machine dilakukan menggunakan Azure Pricing Calculator pada 12 Desember 2026 sebagai dasar perencanaan penggunaan resource IaaS.

### 6.1 Estimated Virtual Machine Specification

| Parameter        | Configuration     |
| ---------------- | ----------------- |
| Region           | Indonesia Central |
| Operating System | Linux             |
| Distribution     | Ubuntu            |
| Tier             | Standard          |
| Instance         | B2ats v2          |
| vCPU             | 2                 |
| RAM              | 1 GiB             |
| Quantity         | 1 VM              |
| Pricing Model    | Pay-as-you-go     |

Spesifikasi tersebut digunakan sebagai konfigurasi awal estimasi biaya pada Azure Pricing Calculator. Pemilihan SKU akhir disesuaikan dengan ketersediaan dan kuota subscription Azure for Students.

### 6.2 Usage Scenarios

| Usage Scenario          | Hours/Month | Estimated Compute Cost |
| ----------------------- | ----------: | ---------------------: |
| Continuous operation    |         730 |                  $7.81 |
| Development and testing |         120 |                  $1.28 |

Skenario development and testing menggunakan asumsi penggunaan VM selama 6 jam per hari, 5 hari per minggu, dan 4 minggu per bulan.

Penggunaan VM hanya selama pengujian berpotensi menghemat biaya komputasi sebesar $6.53 per bulan atau sekitar 83.6% dibandingkan penggunaan penuh.

### 6.3 Cost Considerations

- Estimasi hanya mencakup biaya komputasi Virtual Machine.
- Managed Disks, Public IP, bandwidth, dan resource tambahan belum diperhitungkan.
- Manfaat jatah gratis Azure for Students belum diperhitungkan.
- Biaya aktual dapat berbeda berdasarkan konfigurasi dan durasi penggunaan resource.
- Model harga Pay-as-you-go pada kalkulator digunakan sebagai acuan estimasi, bukan perubahan jenis subscription.

B2ats v2 merupakan kandidat awal berdasarkan biaya komputasi yang relatif rendah. Apabila menggunakan B2ats v2 atau B1s dengan RAM 1 GB, diperlukan konfigurasi swap sebesar 2 GB sesuai panduan Tugas Besar 2.

Pemilihan SKU akhir disesuaikan dengan kebutuhan aplikasi, ketersediaan resource, dan kuota subscription.

Estimasi ini merupakan perencanaan awal, bukan perhitungan total biaya deployment IaaS dan PaaS.

Reference: [Azure Pricing Calculator](https://azure.microsoft.com/pricing/calculator/)

## 7. Governance Activity

Konfigurasi governance dilakukan pada 10 Desember 2026 dan diverifikasi melalui Azure Activity Log.

| Date        | Operation                 | Status    |
| ----------- | ------------------------- | --------- |
| 10 Dec 2026 | Update resource group     | Succeeded |
| 10 Dec 2026 | Create role assignment    | Succeeded |
| 10 Dec 2026 | Create and update budgets | Succeeded |

Pengujian tambahan dilakukan pada 12 Desember 2026.

| Date        | Validation                 | Status    |
| ----------- | -------------------------- | --------- |
| 12 Dec 2026 | Allowed deployment regions | Verified  |
| 12 Dec 2026 | Storage Account deployment | Succeeded |
| 12 Dec 2026 | Storage Account deletion   | Succeeded |

Daftar allowed deployment regions diverifikasi melalui Azure Policy. Keberhasilan pengujian Storage Account diverifikasi melalui Deployment Overview, Resource Overview, dan notifikasi penghapusan pada Azure Portal.

Activity Log digunakan sebagai bukti aktivitas pengelolaan infrastruktur dan kontribusi anggota selama pelaksanaan Tugas Besar 2.

## 8. Resource Management and Security

### 8.1 Resource Management

- Seluruh resource deployment dikelola dalam resource group `rg-k05-antrisehat`.
- Resource deployment diutamakan berada dalam region yang sama.
- Setiap resource yang mendukung tagging menggunakan tag wajib kelompok dan matakuliah.
- Penggunaan kredit dan biaya aktual dipantau secara berkala melalui Azure Cost Management.
- VM di-stop (deallocate) ketika tidak digunakan untuk mengurangi biaya komputasi.
- Flexible Server dihentikan ketika tidak digunakan, dengan mempertimbangkan batasan layanan dan kebutuhan pengujian.
- Masa berlaku budget ditinjau kembali apabila pengerjaan melewati Januari 2027.

### 8.2 Security Guidelines

- Hak akses anggota dibatasi sesuai scope resource group.
- Kredensial, access key, password, dan connection string yang memuat informasi rahasia tidak boleh disimpan dalam repository.
- Konfigurasi aplikasi PaaS dikelola melalui Environment variables pada Azure App Service.
- Inbound rule Network Security Group pada VM dibatasi pada port 22, 80, dan 443 sesuai kebutuhan deployment.
- Port database pada deployment IaaS tidak diekspos ke jaringan publik.
- Firewall MySQL Flexible Server hanya mengizinkan akses dari layanan Azure dan IP anggota sementara apabila diperlukan untuk migrasi.
- Akses sementara untuk migrasi dihapus setelah tidak diperlukan.
- Informasi rahasia pada bukti konfigurasi dan screenshot laporan wajib disamarkan.
- Kredensial yang terindikasi bocor harus segera dirotasi.

### 8.3 Resource Cleanup

Resource sementara dihapus setelah proses pengujian selesai.

Resource deployment utama tetap dipertahankan selama proses pengujian, presentasi, dan penilaian berlangsung, dengan menerapkan penghematan biaya ketika resource tidak digunakan.

Resource group `rg-k05-antrisehat` beserta resource di dalamnya dihapus setelah nilai Tugas Besar 2 diumumkan dan kebutuhan penilaian telah selesai.

## 9. Governance Checklist

### Initial Setup

- [x] Verifikasi subscription Azure for Students
- [x] Verifikasi sisa kredit dan masa berlaku
- [x] Verifikasi allowed deployment regions
- [x] Pemilihan region utama deployment
- [x] Pembuatan resource group
- [x] Konfigurasi tagging resource group
- [x] Konfigurasi IAM Contributor
- [x] Konfigurasi budget dan alert
- [x] Verifikasi Activity Log
- [x] Validasi deployment Storage Account
- [x] Penghapusan Storage Account pengujian
- [x] Estimasi awal biaya komputasi Virtual Machine
- [ ] Verifikasi akses Contributor
- [ ] Verifikasi ketersediaan layanan, SKU, kuota, dan kelayakan jatah gratis

### Deployment and Monitoring

- [ ] Verifikasi penamaan dan tagging seluruh resource
- [ ] Monitoring penggunaan kredit dan biaya aktual
- [ ] Verifikasi konfigurasi keamanan resource
- [ ] Verifikasi kontribusi anggota melalui Activity Log
- [ ] Pengumpulan daftar resource dan bukti governance untuk laporan akhir

### Post-Assessment

- [ ] Penghapusan resource group setelah nilai diumumkan

---

**Maintainer:** Cloud Lead — K05 AntriSehat  
**Last Updated:** 12 Desember 2026
