<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Certificate</title>

    <style>
        body {
            background: #f3f4f6;
            margin: 0;
            padding: 40px; /* FIX: gives space so border never touches PDF edges */
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            font-family: Arial, sans-serif;
        }

        .certificate-container {
            max-width: 768px;
            width: 100%;
            background: white;
            border: 4px solid #4f46e5;
            border-radius: 12px;
            padding: 48px;
            box-shadow: 0 15px 30px rgba(0,0,0,0.15);
            text-align: center;
        }

        .title {
            font-size: 40px;
            font-weight: bold;
            color: #1f2937;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 16px;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 12px;
        }

        .subtitle {
            font-size: 18px;
            color: #4b5563;
            margin-bottom: 32px;
        }

        .name-box {
            background: white;
            padding: 16px 40px;
            border-radius: 8px;
            border: 1px solid #c7d2fe;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            margin-bottom: 32px;
        }

        .name {
            font-size: 28px;
            font-weight: bold;
            color: #4338ca;
            letter-spacing: 1px;
        }

        .quiz-label {
            font-size: 22px;
            color: #374151;
            margin-bottom: 40px;
        }

        .quiz-name {
            font-size: 28px;
            font-weight: bold;
            color: #111827;
            margin-bottom: 48px;
        }

        .date {
            font-size: 18px;
            color: #4b5563;
        }
    </style>
</head>

<body>

<div class="certificate-container">

    <div class="title">
        <svg xmlns="http://www.w3.org/2000/svg" width="52" height="52" fill="#4f46e5" viewBox="0 -960 960 960">
            <path d="m387-412 35-114-92-74h114l36-112 36 112h114l-93 74 35 114-92-71-93 71ZM240-40v-309q-38-42-59-96t-21-115q0-134 93-227t227-93q134 0 227 93t93 227q0 61-21 115t-59 96v309l-240-80-240 80Zm240-280q100 0 170-70t70-170q0-100-70-170t-170-70q-100 0-170 70t-70 170q0 100 70 170t170 70ZM320-159l160-41 160 41v-124q-35 20-75.5 31.5T480-240q-44 0-84.5-11.5T320-283v124Zm160-62Z"/>
        </svg>
        Certificate of Completion
    </div>

    <p class="subtitle">This certificate is proudly presented to</p>

    <div class="name-box">
        <div class="name">{{ $data['name'] }}</div>
    </div>

    <p class="quiz-label">for successfully completing the quiz</p>

    <div class="quiz-name">{{ $data['quiz'] }}</div>

    <p class="date">
        Awarded on: <strong>{{ date('d-m-Y') }}</strong>
    </p>

</div>

</body>
</html>
