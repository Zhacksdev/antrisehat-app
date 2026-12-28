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
| Available Credit   | $76                                |
| Credit Expiration  | 24 September 2027                  |
| Primary Region     | Indonesia Central                  |

Sisa kredit tercatat $84 pada 12 Desember 2026 dan $76 pada 28 Desember 2026. Subscription Azure for Students digunakan sebagai langganan utama untuk deployment AntriSehat.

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

### Actual Service Configuration

Hasil verifikasi Azure Portal pada 28 Desember 2026:

| Azure Service | Actual Configuration | Observed Status |
| --- | --- | --- |
| Virtual Machine | Ubuntu 24.04 LTS, Standard B2ats v2 | Stopped (deallocated) |
| App Service Plan | Linux, F1 Free | Ready |
| MySQL Flexible Server | Burstable B1ms, 2 GiB RAM, 20 GiB storage | Stopped |
| Function App | Windows, Y1 Consumption | Stopped |

Resource utama telah tersedia. Kelayakan jatah gratis, sisa kuota, dan keberhasilan pengujian fungsional belum diverifikasi secara menyeluruh. Jadwal Timer Trigger pukul 00.00 WIB merupakan target konfigurasi; keberhasilan eksekusinya perlu dikonfirmasi kepada engineer terkait.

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

Pengujian ini mengonfirmasi keberhasilan deployment Storage Account di Indonesia Central. Ketersediaan resource utama selanjutnya dikonfirmasi melalui Resource Group Overview pada 28 Desember 2026.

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

| Resource | Resource Name | Status |
| --- | --- | --- |
| Resource Group | `rg-k05-antrisehat` | Created |
| Virtual Machine | `vm-k05-antrisehat` | Created |
| App Service Plan | `asp-k05-antrisehat` | Created |
| Web App | `web-k05-antrisehat` | Created |
| MySQL Flexible Server | `db-k05-antrisehat-0702` | Created |
| Function App | `func-k05-antrisehat-0702` | Created |
| Budget | `budget-k05-antrisehat` | Created |

### Resource Inventory

Daftar 15 resource pada 28 Desember 2026:

| Resource Type | Resource Name | Region |
| --- | --- | --- |
| Virtual Machine | `vm-k05-antrisehat` | Indonesia Central |
| Public IP | `pip-k05-antrisehat` | Indonesia Central |
| Network Security Group | `nsg-k05-antrisehat` | Indonesia Central |
| Virtual Network | `vnet-k05-antrisehat` | Indonesia Central |
| Network Interface | `vm-k05-antrisehat837` | Indonesia Central |
| Managed Disk | `vm-k05-antrisehat_OsDisk_1_7bdf483fd6f149ae80dc81a5970d01b5` | Indonesia Central |
| App Service Plan | `asp-k05-antrisehat` | Indonesia Central |
| App Service | `web-k05-antrisehat` | Indonesia Central |
| MySQL Flexible Server | `db-k05-antrisehat-0702` | Indonesia Central |
| Function App | `func-k05-antrisehat-0702` | Indonesia Central |
| Consumption Plan | `ASP-rgk05antrisehat-8fde` | Indonesia Central |
| Storage Account | `rgk05antrisehatb8e4` | Indonesia Central |
| Application Insights | `appi-k05-antrisehat` | Indonesia Central |
| Log Analytics Workspace | Workspace terkait resource group K05 (nama otomatis Azure) | Indonesia Central |
| Action Group | `Application Insights Smart Detection` | Global |

Resource pendukung menggunakan nama yang dihasilkan Azure atau mengikuti batasan penamaan layanan. Keberadaan resource tidak dengan sendirinya membuktikan keberhasilan pengujian aplikasi.

### 3.3 Resource Tagging

| Tag Name     | Tag Value        |
| ------------ | ---------------- |
| `kelompok`   | `K05`            |
| `matakuliah` | `komputasi-awan` |

Kedua tag telah diterapkan pada resource group dan Storage Account pengujian. Pada 28 Desember 2026, seluruh 15 resource deployment diverifikasi memiliki kedua tag wajib (15/15, 100%).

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

Role assignment telah berhasil dikonfigurasi. Akses operasional ketiga anggota telah dikonfirmasi melalui aktivitas Azure yang berhasil menggunakan akun masing-masing pada 14–27 Desember 2026.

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

### 5.3 Actual Cost Monitoring

| Metric | Value (28 Dec 2026) |
| --- | ---: |
| Resource Group Actual Cost — December | $2.93 |
| Resource Group Forecast — December | $3.67 |
| Monthly Budget | $10.00 |
| Budget Utilization | 29.3% |
| Remaining Monthly Budget | $7.07 |
| Subscription Available Credit | $76 |
| Subscription Actual Cost — December | $11.19 |

Biaya kelompok masih di bawah budget bulanan. Komponen biaya utama adalah Public IP ($1.66), OS Disk ($1.08), dan MySQL Flexible Server ($0.19). Biaya App Service dan Function App masing-masing tercatat kurang dari $0.01. Angka biaya dapat mengalami pembulatan dan keterlambatan pelaporan. Forecast merupakan perkiraan, bukan batas biaya. Biaya subscription mencakup resource di luar kelompok.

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

SKU aktual VM telah dikonfirmasi menggunakan Standard B2ats v2 pada 28 Desember 2026. Konfigurasi swap dan kelayakan jatah gratis belum diverifikasi dalam pengecekan governance ini.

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

### 7.1 Resource Provider Registration

Cloud Lead melakukan registrasi `Microsoft.Insights` dan `Microsoft.OperationalInsights` pada tingkat subscription untuk mendukung konfigurasi Application Insights dan Log Analytics oleh Azure Challenge Engineer. Registrasi dilakukan tanpa memperluas scope Contributor. Aktivitas tingkat subscription tidak ditampilkan pada Activity Log resource group.

### 7.2 Team Activity Verification

Activity Log resource group pada 28 Desember 2026 menampilkan 189 aktivitas. Keempat anggota memiliki aktivitas berstatus Succeeded.

| Member | Date | Verified Activity Examples |
| --- | --- | --- |
| Cloud Lead | 10–12 Dec 2026 | Resource group, role assignment, budget, deployment validation, storage deletion |
| IaaS Engineer | 14 Dec 2026 | Security rules, VM restart and deallocation |
| PaaS Engineer | 21–22 Dec 2026 | Web App configuration, source control, database and firewall configuration |
| Azure Challenge Engineer | 26–27 Dec 2026 | Insights configuration, workspace creation, function trigger synchronization |

Activity Log membuktikan aktivitas pengelolaan Azure, bukan keberhasilan seluruh pengujian fungsional. Beberapa operasi gagal juga tercatat; penyelesaian setiap kegagalan belum diverifikasi secara terpisah.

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

### Observed Security and Operational Status

Berdasarkan pengecekan 28 Desember 2026:

- NSG mengizinkan SSH (TCP 22) dari satu IP khusus engineer dan HTTP/HTTPS (TCP 80/443) dari publik. Tidak terdapat custom inbound allow untuk port MySQL 3306.
- VM berstatus Stopped (deallocated), MySQL Flexible Server dan Function App berstatus Stopped. Disk dan Public IP tetap dapat menimbulkan biaya.
- App Service Plan F1 dan Y1 berstatus Ready. Status plan tidak membuktikan aplikasi berjalan.
- Konfigurasi firewall MySQL belum dapat diperiksa karena menu Networking tidak tersedia saat server dihentikan.
- Runtime version Function App menampilkan Error saat dihentikan; penyebab dan keberhasilan Timer Trigger belum dikonfirmasi.
- Pemeriksaan kredensial repository, konfigurasi environment variables, dan pengujian konektivitas belum dilakukan dalam pengecekan ini.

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
- [x] Verifikasi akses Contributor
- [x] Verifikasi keberadaan resource utama dan SKU aktual
- [ ] Konfirmasi sisa kuota dan kelayakan jatah gratis

### Deployment and Monitoring

- [x] Inventarisasi nama resource dan verifikasi tagging 15/15 resource
- [x] Registrasi resource provider monitoring
- [x] Monitoring penggunaan kredit dan biaya aktual per 28 Desember 2026
- [x] Verifikasi inbound NSG dan status operasional VM
- [ ] Konfirmasi firewall database dan konfigurasi keamanan lainnya
- [ ] Konfirmasi keberhasilan Timer Trigger
- [x] Verifikasi kontribusi anggota melalui Activity Log
- [ ] Pengumpulan daftar resource dan bukti governance untuk laporan akhir

### Post-Assessment

- [ ] Penghapusan resource group setelah nilai diumumkan

---

**Maintainer:** Cloud Lead — K05 AntriSehat  
**Last Updated:** 28 Desember 2026