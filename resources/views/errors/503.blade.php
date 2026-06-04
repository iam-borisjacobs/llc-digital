<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>500 Internal server error</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            color: #404040;
            background-color: #fcfcfc;
            line-height: 1.5;
        }
        .header {
            padding: 40px 20px;
            max-width: 1000px;
            margin: 0 auto;
        }
        .header h1 {
            font-size: 56px;
            font-weight: 300;
            color: #404040;
            display: inline-block;
            margin-right: 20px;
        }
        .header .ray-id {
            font-size: 14px;
            color: #999;
            vertical-align: middle;
            display: inline-block;
        }
        .header .subtitle {
            font-size: 28px;
            font-weight: 300;
            color: #999;
            margin-top: -5px;
        }
        .status-section {
            background-color: #ededed;
            border-top: 1px solid #e0e0e0;
            border-bottom: 1px solid #e0e0e0;
            padding: 60px 20px;
            position: relative;
        }
        .status-section::after {
            content: '';
            position: absolute;
            bottom: -20px;
            left: 50%;
            margin-left: -20px;
            border-width: 20px 20px 0;
            border-style: solid;
            border-color: #ededed transparent transparent transparent;
        }
        .status-container {
            max-width: 800px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            text-align: center;
        }
        .column {
            width: 30%;
            position: relative;
        }
        .icon-container {
            height: 100px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
            position: relative;
        }
        .icon-svg {
            fill: #999;
            width: 80px;
            height: 80px;
        }
        .badge {
            position: absolute;
            bottom: 5px;
            right: 50%;
            margin-right: -45px;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 0 0 4px #ededed;
        }
        .badge.success {
            background-color: #82b541;
        }
        .badge.error {
            background-color: #bd362f;
        }
        .badge svg {
            fill: #fff;
            width: 16px;
            height: 16px;
        }
        .label-top {
            font-size: 14px;
            color: #555;
            margin-bottom: 5px;
        }
        .label-mid {
            font-size: 22px;
            color: #a5a5a5;
            font-weight: 300;
            margin-bottom: 5px;
        }
        .label-status {
            font-size: 18px;
            font-weight: 400;
        }
        .status-success {
            color: #82b541;
        }
        .status-error {
            color: #bd362f;
        }
        .arrow {
            width: 10%;
            display: flex;
            justify-content: center;
        }
        .arrow svg {
            fill: #999;
            width: 60px;
            height: 20px;
        }
        .info-section {
            max-width: 1000px;
            margin: 60px auto 40px;
            padding: 0 20px;
            display: flex;
            justify-content: space-between;
        }
        .info-column {
            width: 45%;
        }
        .info-column h2 {
            font-size: 24px;
            font-weight: 400;
            color: #404040;
            margin-bottom: 15px;
        }
        .info-column p {
            font-size: 14px;
            color: #404040;
        }
        @media (max-width: 768px) {
            .status-container {
                flex-direction: column;
            }
            .column {
                width: 100%;
                margin-bottom: 40px;
            }
            .arrow {
                display: none;
            }
            .info-section {
                flex-direction: column;
            }
            .info-column {
                width: 100%;
                margin-bottom: 30px;
            }
        }
    </style>
</head>
<body>

    <div class="header">
        <h1>Error 500</h1>
        <span class="ray-id">Ray ID: {{ substr(md5(uniqid()), 0, 16) }} &bull; {{ gmdate('Y-m-d H:i:s') }} UTC</span>
        <div class="subtitle">Internal server error</div>
    </div>

    <div class="status-section">
        <div class="status-container">
            <!-- Browser -->
            <div class="column">
                <div class="icon-container">
                    <svg class="icon-svg" viewBox="0 0 64 64" xmlns="http://www.w3.org/2000/svg">
                        <path d="M4 12h56v40H4z" fill="#a5a5a5"/>
                        <path d="M4 12h56v12H4z" fill="#909090"/>
                        <circle cx="10" cy="18" r="2" fill="#fff"/>
                        <circle cx="16" cy="18" r="2" fill="#fff"/>
                        <circle cx="22" cy="18" r="2" fill="#fff"/>
                        <path d="M28 16h26v4H28z" fill="#fff" opacity="0.5"/>
                    </svg>
                    <div class="badge success">
                        <svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                    </div>
                </div>
                <div class="label-top">You</div>
                <div class="label-mid">Browser</div>
                <div class="label-status status-success">Working</div>
            </div>

            <div class="arrow">
                <svg viewBox="0 0 64 24" xmlns="http://www.w3.org/2000/svg">
                    <path d="M0 12l10-8v5h44V4l10 8-10 8v-5H10v5z"/>
                </svg>
            </div>

            <!-- Cloudflare -->
            <div class="column">
                <div class="icon-container">
                    <svg class="icon-svg" viewBox="0 0 64 64" xmlns="http://www.w3.org/2000/svg">
                        <path d="M46 22a16 16 0 00-31.2 5 12 12 0 00-2.8 23.6h34a14 14 0 000-28.6z" fill="#a5a5a5"/>
                    </svg>
                    <div class="badge error">
                        <svg viewBox="0 0 24 24"><path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z"/></svg>
                    </div>
                </div>
                <div class="label-top">Chicago</div>
                <div class="label-mid">Cloudflare</div>
                <div class="label-status status-error">Error</div>
            </div>

            <div class="arrow">
                <svg viewBox="0 0 64 24" xmlns="http://www.w3.org/2000/svg">
                    <path d="M0 12l10-8v5h44V4l10 8-10 8v-5H10v5z"/>
                </svg>
            </div>

            <!-- Host -->
            <div class="column">
                <div class="icon-container">
                    <svg class="icon-svg" viewBox="0 0 64 64" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 20h40v24H12z" fill="#a5a5a5" rx="4"/>
                        <path d="M12 36h40v8H12z" fill="#909090" opacity="0.3"/>
                        <circle cx="48" cy="32" r="3" fill="#fff"/>
                        <path d="M16 30h24v4H16z" fill="#fff" opacity="0.5"/>
                    </svg>
                    <div class="badge success">
                        <svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                    </div>
                </div>
                <div class="label-top">{{ request()->getHost() }}</div>
                <div class="label-mid">Host</div>
                <div class="label-status status-success">Working</div>
            </div>
        </div>
    </div>

    <div class="info-section">
        <div class="info-column">
            <h2>What happened?</h2>
            <p>There is an internal server error on Cloudflare's network.</p>
        </div>
        <div class="info-column">
            <h2>What can I do?</h2>
            <p>Please try again in a few minutes.</p>
        </div>
    </div>

</body>
</html>
