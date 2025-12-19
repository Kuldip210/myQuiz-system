<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Certificate</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 min-h-screen flex flex-col justify-center items-center">

   <!-- Top Buttons Row -->
   <div class="relative w-full max-w-3xl mx-auto mb-6">

        <!-- Download Button Center -->
        <div class="flex justify-center">
            <a href="/download-certificate"
               class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 px-6 rounded-lg shadow transition">
               Download
            </a>
        </div>

        <!-- Back Button Right Side -->
        <a class="absolute right-0 top-2 text-gray-700 font-bold text-sm flex items-center gap-1 hover:opacity-75 transition"
           href="{{ url('quiz-result/' . $data['recordId']) }}">
            <img width="25" height="25"
                 src="https://img.icons8.com/ios-glyphs/30/circled-left-2.png"
                 alt="Back Icon"/>
            Back
        </a>

   </div>

    <!-- Certificate Container -->
    <div class="max-w-3xl w-full mx-auto bg-white border-4 border-indigo-600 rounded-xl shadow-xl p-12 text-center">

        <!-- Title -->
        <h1 class="text-4xl font-bold text-gray-800 uppercase tracking-wide mb-4 flex items-center justify-center gap-3">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 text-indigo-600" fill="currentColor" viewBox="0 -960 960 960">
                <path d="m387-412 35-114-92-74h114l36-112 36 112h114l-93 74 35 114-92-71-93 71ZM240-40v-309q-38-42-59-96t-21-115q0-134 93-227t227-93q134 0 227 93t93 227q0 61-21 115t-59 96v309l-240-80-240 80Zm240-280q100 0 170-70t70-170q0-100-70-170t-170-70q-100 0-170 70t-70 170q0 100 70 170t170 70ZM320-159l160-41 160 41v-124q-35 20-75.5 31.5T480-240q-44 0-84.5-11.5T320-283v124Zm160-62Z"/>
            </svg>
            Certificate of Completion
        </h1>
 
        <p class="text-lg text-gray-600 mb-8">
            This certificate is proudly presented to
        </p>

        <!-- Name Section -->
        <div class="bg-white px-10 py-4 rounded-lg shadow-md font-semibold border border-indigo-200 mb-8">
            <h2 class="text-2xl font-bold text-indigo-700 tracking-wide text-center">
                {{ $data['name'] }}
            </h2>
        </div>

        <p class="text-xl text-gray-700 mb-10">
            for successfully completing the quiz
        </p>

        <!-- Quiz Name -->
        <h3 class="text-2xl font-bold text-gray-900 mb-12">
            {{ $data['quiz'] }}
        </h3>

        <!-- Date -->
        <p class="text-lg text-gray-600">
            Awarded on: <span class="font-semibold">{{ date('d-m-Y') }}</span>
        </p>

    </div>

</body>
</html>
