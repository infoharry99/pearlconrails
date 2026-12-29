<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Database Setup — Pearlcon Rail Admin</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Space Grotesk', sans-serif; }
    body { background: #0D1F3C; color: #F8FAFC; min-height: 100vh; padding: 40px 20px; }
    .wrap { max-width: 860px; margin: 0 auto; }
    .card { background: #13284A; border: 1px solid #24406B; border-radius: 14px; padding: 32px; box-shadow: 0 20px 50px rgba(0,0,0,0.35); }
    .header { display: flex; align-items: center; justify-content: space-between; gap: 16px; border-bottom: 1px solid #24406B; padding-bottom: 20px; margin-bottom: 24px; flex-wrap: wrap; }
    .badge { display: inline-flex; align-items: center; gap: 6px; padding: 6px 12px; border-radius: 999px; font-size: 13px; font-weight: 600; }
    .badge-ok { background: rgba(34,197,94,0.18); color: #4ADE80; border: 1px solid rgba(34,197,94,0.35); }
    .badge-err { background: rgba(239,68,68,0.18); color: #F87171; border: 1px solid rgba(239,68,68,0.35); }
    h1 { font-size: 24px; margin-bottom: 6px; }
    h2 { font-size: 16px; color: #E98423; margin: 22px 0 12px; text-transform: uppercase; letter-spacing: 0.06em; }
    .meta { color: #CBD5E1; font-size: 14px; }
    .alert { padding: 14px 16px; border-radius: 10px; margin-bottom: 18px; font-size: 14px; line-height: 1.5; }
    .alert-err { background: rgba(239,68,68,0.15); border: 1px solid rgba(239,68,68,0.4); color: #FECACA; }
    .alert-info { background: rgba(233,132,35,0.12); border: 1px solid rgba(233,132,35,0.45); color: #FDE68A; }
    table { width: 100%; border-collapse: collapse; margin-top: 8px; }
    th, td { text-align: left; padding: 12px 14px; border-bottom: 1px solid #24406B; font-size: 14px; }
    th { color: #94A3B8; font-weight: 600; background: #0D1F3C; }
    .step { display: flex; gap: 10px; align-items: flex-start; padding: 10px 12px; border-radius: 8px; background: rgba(13,31,60,0.6); margin-bottom: 8px; font-size: 13.5px; color: #E2E8F0; }
    .ok { color: #4ADE80; } .warn { color: #FBBF24; }
    .actions { display: flex; gap: 12px; margin-top: 28px; flex-wrap: wrap; }
    .btn { display: inline-flex; align-items: center; gap: 8px; padding: 11px 20px; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 14px; }
    .btn-primary { background: #E98423; color: #0D1F3C; }
    .btn-secondary { background: transparent; color: #F8FAFC; border: 1px solid #3B5B8C; }
    code { background: #0D1F3C; padding: 2px 7px; border-radius: 5px; color: #FDBA74; font-family: monospace; font-size: 13px; }
  </style>
</head>
<body>
  <div class="wrap">
    <div class="card">
      <div class="header">
        <div>
          <h1><i class="fa-solid fa-database" style="color:#E98423;margin-right:8px;"></i> Database Setup &amp; Sync</h1>
          <p class="meta">Connection: <code>{{ $defaultConnection }}</code> &nbsp;|&nbsp; Database: <code>{{ $dbName }}</code></p>
        </div>
        @if($error)
          <span class="badge badge-err"><i class="fa-solid fa-circle-xmark"></i> Setup Error</span>
        @else
          <span class="badge badge-ok"><i class="fa-solid fa-circle-check"></i> Database Ready</span>
        @endif
      </div>

      @if($error)
        <div class="alert alert-err">
          <strong>Error:</strong> {{ $error }}
        </div>
      @endif

      @if($defaultAdminCreated)
        <div class="alert alert-info">
          <strong><i class="fa-solid fa-key"></i> Default Admin Account Created:</strong><br>
          Email: <code>{{ $defaultAdminEmail }}</code> &nbsp;&nbsp; Password: <code>{{ $defaultAdminPassword }}</code><br>
          <span style="font-size:12.5px;opacity:0.9;">Please change this password after logging in from the Admin Users tab.</span>
        </div>
      @endif

      <h2>Tables Status</h2>
      <table>
        <thead>
          <tr>
            <th>Table Name</th>
            <th>Status</th>
            <th>Total Rows</th>
          </tr>
        </thead>
        <tbody>
          @forelse($tablesStatus as $table)
            <tr>
              <td><code>{{ $table['name'] }}</code></td>
              <td>{{ $table['action'] }}</td>
              <td>{{ $table['rows'] }}</td>
            </tr>
          @empty
            <tr>
              <td colspan="3" style="color:#94A3B8;">No tables processed.</td>
            </tr>
          @endforelse
        </tbody>
      </table>

      <h2>Setup Log</h2>
      @foreach($steps as $step)
        <div class="step">
          <i class="fa-solid {{ $step['status'] === 'ok' ? 'fa-check-circle ok' : 'fa-triangle-exclamation warn' }}" style="margin-top:2px;"></i>
          <span>{{ $step['label'] }}</span>
        </div>
      @endforeach

      <div class="actions">
        <a href="{{ route('admin.login') }}" class="btn btn-primary"><i class="fa-solid fa-right-to-bracket"></i> Open Admin Login</a>
        <a href="{{ route('blogs.index') }}" class="btn btn-secondary"><i class="fa-solid fa-newspaper"></i> View Blogs Page</a>
        <a href="{{ route('home') }}" class="btn btn-secondary"><i class="fa-solid fa-globe"></i> Back to Website</a>
      </div>
    </div>
  </div>
</body>
</html>
