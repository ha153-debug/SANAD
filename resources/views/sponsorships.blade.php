@extends('layouts.app')

@section('title', 'إدارة الكفالات')

@section('content')
    <div class="page-header">
        <h1>إدارة الكفالات</h1>
        <a class="button" href="/sponsorships/create">+ إضافة كفالة</a>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>الرقم</th>
                    <th>اليتيم</th>
                    <th>الكفيل</th>
                    <th>نوع الكفالة</th>
                    <th>المبلغ</th>
                    <th>تاريخ البداية</th>
                    <th>الحالة</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>1</td>
                    <td>OR-001</td>
                    <td>كفيل تجريبي</td>
                    <td>شهرية</td>
                    <td>100</td>
                    <td>2026-01-01</td>
                    <td>نشطة</td>
                    <td>
                        <a href="/sponsorships/1">عرض</a>
                        <a href="/sponsorships/1/edit">تعديل</a>
                    </td>
                </tr>
                <tr>
                    <td>2</td>
                    <td>OR-002</td>
                    <td>كفيل تجريبي</td>
                    <td>لمرة واحدة</td>
                    <td>250</td>
                    <td>2026-02-01</td>
                    <td>مكتملة</td>
                    <td>
                        <a href="/sponsorships/2">عرض</a>
                        <a href="/sponsorships/2/edit">تعديل</a>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
@endsection
