// /patient/patient.js
import {
  addDoc,
  collection,
  deleteDoc,
  doc,
  onSnapshot,
  setDoc
} from "https://www.gstatic.com/firebasejs/9.22.2/firebase-firestore.js";
import { db } from "../common/firebase.js";

let localStream = null;
let remoteStream = new MediaStream();
let peerConnection = null;
let currentCallDoc = null;

const servers = {
  iceServers: [
    { urls: "stun:stun.l.google.com:19302" }
  ]
};

const connectButton = document.getElementById("connectButton");
const statusText = document.getElementById("status");
const localVideo = document.getElementById("localVideo");
const remoteVideo = document.getElementById("remoteVideo");
const hangUpButton = document.getElementById("hangUp");
hangUpButton.style.display = "none"; // hide initially

connectButton.onclick = async () => {
  connectButton.disabled = true;
  statusText.textContent = "Status: Requesting consultation...";

  localStream = await navigator.mediaDevices.getUserMedia({ video: true, audio: true });
  localVideo.srcObject = localStream;

  // ✅ Get callId from URL
  const urlParams = new URLSearchParams(window.location.search);
  const callId = urlParams.get("callId");

  if (!callId) {
    alert("No call ID provided.");
    throw new Error("Missing callId in URL");
  }

  const callDocRef = doc(db, "calls", callId);
  currentCallDoc = callDocRef;

  await setDoc(callDocRef, {
    status: "waiting",
    createdAt: new Date()
  });

  peerConnection = new RTCPeerConnection(servers);
  localStream.getTracks().forEach(track => peerConnection.addTrack(track, localStream));

  peerConnection.onicecandidate = event => {
    if (event.candidate) {
      addDoc(collection(callDocRef, "offerCandidates"), event.candidate.toJSON());
    }
  };

  peerConnection.ontrack = event => {
    event.streams[0].getTracks().forEach(track => remoteStream.addTrack(track));
  };
  remoteVideo.srcObject = remoteStream;

  const offerDescription = await peerConnection.createOffer();
  await peerConnection.setLocalDescription(offerDescription);

  await setDoc(callDocRef, {
    offer: {
      type: offerDescription.type,
      sdp: offerDescription.sdp
    }
  }, { merge: true });

  onSnapshot(callDocRef, snapshot => {
    const data = snapshot.data();
    if (data?.answer && !peerConnection.currentRemoteDescription) {
      const answerDescription = new RTCSessionDescription(data.answer);
      peerConnection.setRemoteDescription(answerDescription).then(() => {
        statusText.textContent = "Status: Connected with doctor";
        hangUpButton.style.display = "inline-block";
      });
    }
    if (data?.status === "declined") {
      statusText.textContent = "Status: Doctor declined the consultation";
      cleanup();
    }
  });

  onSnapshot(collection(callDocRef, "answerCandidates"), snapshot => {
    snapshot.docChanges().forEach(change => {
      if (change.type === "added") {
        const candidate = new RTCIceCandidate(change.doc.data());
        peerConnection.addIceCandidate(candidate);
      }
    });
  });
};

function cleanup() {
  if (peerConnection) {
    peerConnection.close();
    peerConnection = null;
  }
  if (localStream) {
    localStream.getTracks().forEach(track => track.stop());
    localStream = null;
  }
  if (currentCallDoc) {
    deleteDoc(currentCallDoc);
    currentCallDoc = null;
  }
  hangUpButton.style.display = "none";
  connectButton.disabled = false;
}

// Toggle Audio/Video

// Mute/Unmute Audio
let isAudio = true;
document.getElementById("toggleAudio").addEventListener("click", () => {
  isAudio = !isAudio;
  localStream.getAudioTracks().forEach(track => track.enabled = isAudio);
  document.getElementById("toggleAudio").innerHTML = 
    `<span class="material-icons">${isAudio ? 'volume_up' : 'volume_off'}</span> ${isAudio ? "Unmute" : "Mute"}`;
});

// Toggle Camera
let isVideo = true;
document.getElementById("toggleVideo").addEventListener("click", () => {
  isVideo = !isVideo;
  localStream.getVideoTracks().forEach(track => track.enabled = isVideo);
  document.getElementById("toggleVideo").innerHTML = 
    `<span class="material-icons">${isVideo ? 'videocam' : 'videocam_off'}</span> ${isVideo ? "Turn Off Camera" : "Turn On Camera"}`;
});



document.getElementById("hangUp").addEventListener("click", () => {
  if (peerConnection) {
    peerConnection.close();
  }
  if (localStream) {
    localStream.getTracks().forEach(track => track.stop());
  }
  alert("Call ended.");
  window.location.reload();
});
